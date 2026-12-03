<?php

namespace App\Services\Member;

use App\Exceptions\GlobalException;
use App\Models\Member\Member;
use App\Models\Member\MemberFaceVerifyRecord;
use App\Utils\AliyunFaceVerifyUtil;
use Illuminate\Support\Facades\Cache;

class MemberFaceVerifyService
{
    protected $record;
    protected $aliyunFaceVerifyUtil;

    public function __construct(MemberFaceVerifyRecord $record, AliyunFaceVerifyUtil $aliyunFaceVerifyUtil)
    {
        $this->record = $record;
        $this->aliyunFaceVerifyUtil = $aliyunFaceVerifyUtil;
    }

    public function status(Member $member): array
    {
        $this->refreshLatestPending($member);
        $member = Member::query()->find($member->id);
        $lockSeconds = $this->lockSeconds($member->id);

        return [
            'enabled' => $this->isEnabled(),
            'is_realname' => (int) $member->is_realname,
            'need_realname' => !$this->hasRealname($member),
            'verified' => $this->hasPassed($member),
            'withdraw_face_verified_at' => $member->withdraw_face_verified_at,
            'locked' => $lockSeconds > 0,
            'lock_seconds' => $lockSeconds,
            'retry_left' => max(0, $this->failLimit() - $this->failCount($member->id)),
            'realname_page' => '/member/info/realname',
        ];
    }

    public function init(Member $member, array $input): array
    {
        if ($this->hasPassed($member)) {
            return $this->status($member);
        }
        $scene = $this->scene($input['scene'] ?? 'withdraw');
        $this->ensureCanVerify($member, $scene);

        $metaInfo = $input['metaInfo'] ?? $input['meta_info'] ?? '{}';
        $record = $this->record->newQuery()->create([
            'member_id' => $member->id,
            'scene' => $scene,
            'status' => 1,
            'ip' => get_client_ip(),
            'user_agent' => request()->userAgent(),
        ]);

        try {
            $response = $this->aliyunFaceVerifyUtil->initFaceVerify([
                'realname' => $member->realname,
                'idcard' => $member->id_card,
                'meta_info' => $metaInfo,
                'return_url' => $input['return_url'] ?? '',
                'outer_order_no' => $scene . '_' . $member->id . '_' . $record->id . '_' . time(),
            ]);
        } catch (\Exception $e) {
            $record->update([
                'status' => 3,
                'result_code' => 'INIT_ERROR',
                'fail_reason' => $e->getMessage(),
            ]);
            throw $e instanceof GlobalException ? $e : new GlobalException($e->getMessage());
        }

        $result = $response['ResultObject'] ?? [];
        $certifyId = $result['CertifyId'] ?? $response['CertifyId'] ?? '';
        if (!$certifyId) {
            $record->update([
                'status' => 3,
                'result_code' => (string) ($response['Code'] ?? 'INIT_ERROR'),
                'fail_reason' => '阿里云未返回认证ID',
                'raw_response' => json_encode($response, JSON_UNESCAPED_UNICODE),
            ]);
            throw new GlobalException('人脸认证初始化失败');
        }

        $record->update([
            'certify_id' => $certifyId,
            'request_id' => $response['RequestId'] ?? '',
            'result_code' => (string) ($response['Code'] ?? ''),
            'fail_reason' => null,
            'raw_response' => json_encode($response, JSON_UNESCAPED_UNICODE),
        ]);

        $certifyUrl = $result['CertifyUrl'] ?? $response['CertifyUrl'] ?? '';
        if (!$certifyUrl) {
            $record->update([
                'status' => 3,
                'result_code' => 'CERTIFY_URL_EMPTY',
                'fail_reason' => '阿里云未返回认证地址，请检查客户端 MetaInfo',
            ]);
            throw new GlobalException('阿里云未返回认证地址，请刷新页面后重试');
        }

        return [
            'record_id' => $record->id,
            'certify_id' => $certifyId,
            'certify_url' => $certifyUrl,
            'scene' => $scene,
        ];
    }

    public function result(Member $member, array $input): array
    {
        $scene = $this->scene($input['scene'] ?? 'withdraw');
        $certifyId = $input['certify_id'] ?? $input['certifyId'] ?? '';
        $recordId = $input['record_id'] ?? 0;
        $query = $this->record->newQuery()->where('member_id', $member->id)->where('scene', $scene);
        if ($recordId) {
            $query->where('id', $recordId);
        } else {
            $query->where('certify_id', $certifyId);
        }
        $record = $query->orderByDesc('id')->first();
        if (!$record || !$record->certify_id) {
            throw new GlobalException('认证记录不存在');
        }
        if ((int) $record->status === 2) {
            Member::query()->where('id', $member->id)->whereNull('withdraw_face_verified_at')->update([
                'withdraw_face_verified_at' => $record->verified_at ?: now(),
            ]);
            Cache::forget('member:' . $member->id);
            return [
                'passed' => true,
                'message' => '认证成功',
                'status' => $this->status($member),
            ];
        }
        if ((int) $record->status !== 1) {
            return [
                'passed' => false,
                'message' => $record->fail_reason ?: '认证失败',
                'status' => $this->status($member),
            ];
        }

        try {
            $result = $this->aliyunFaceVerifyUtil->describeFaceVerify($record->certify_id);
        } catch (\Exception $e) {
            $record->update([
                'result_code' => 'QUERY_ERROR',
                'fail_reason' => $e->getMessage(),
            ]);
            throw $e instanceof GlobalException ? $e : new GlobalException($e->getMessage());
        }
        if ($result['passed']) {
            $record->update([
                'status' => 2,
                'request_id' => $result['request_id'],
                'result_code' => $result['code'],
                'fail_reason' => null,
                'raw_response' => json_encode($result['raw'], JSON_UNESCAPED_UNICODE),
                'verified_at' => now(),
            ]);
            Member::query()->where('id', $member->id)->whereNull('withdraw_face_verified_at')->update([
                'withdraw_face_verified_at' => now(),
            ]);
            Cache::forget('member:' . $member->id);
            $this->clearFailures($member->id, $scene);
        } else {
            $record->update([
                'status' => 3,
                'request_id' => $result['request_id'],
                'result_code' => $result['code'],
                'fail_reason' => $result['message'] ?: '人脸认证未通过',
                'raw_response' => json_encode($result['raw'], JSON_UNESCAPED_UNICODE),
            ]);
            $this->recordFailure($member->id, $scene);
        }

        return [
            'passed' => $result['passed'],
            'message' => $result['passed'] ? '认证成功' : ($result['message'] ?: '认证失败'),
            'status' => $this->status($member),
        ];
    }

    public function ensureWithdrawAllowed(Member $member): void
    {
        $member = Member::query()->find($member->id);
        if (!$member) {
            throw new GlobalException('用户不存在');
        }
        if (!$this->hasRealname($member)) {
            throw new GlobalException('请先完成实名认证', 201, [
                'need_realname' => 1,
                'page' => '/member/info/realname',
            ]);
        }
        if (!$this->hasPassed($member)) {
            throw new GlobalException('请先完成人脸认证', 201, [
                'face_required' => 1,
            ]);
        }
    }

    public function requiresVerification(): bool
    {
        return $this->isEnabled();
    }

    public function hasPassed(Member $member): bool
    {
        if (!$this->isEnabled() || !empty($member->withdraw_face_verified_at)) return true;
        return $this->record->newQuery()
            ->where('member_id', $member->id)
            ->whereIn('scene', ['withdraw', 'alipay_bind'])
            ->where('status', 2)
            ->whereNotNull('verified_at')
            ->exists();
    }

    protected function ensureCanVerify(Member $member, string $scene = 'withdraw'): void
    {
        if (!$this->hasRealname($member)) {
            throw new GlobalException('请先完成实名认证', 201, [
                'need_realname' => 1,
                'page' => '/member/info/realname',
            ]);
        }
        if ($this->hasPassed($member)) {
            throw new GlobalException('已完成人脸认证，无需重复认证');
        }
        $lockSeconds = $this->lockSeconds($member->id, $scene);
        if ($lockSeconds > 0) {
            throw new GlobalException('人脸认证失败次数过多，请 ' . ceil($lockSeconds / 60) . ' 分钟后再试');
        }
    }

    protected function refreshLatestPending(Member $member): void
    {
        if ($this->hasPassed($member)) {
            return;
        }
        $record = $this->record->newQuery()
            ->where('member_id', $member->id)
            ->where('scene', 'withdraw')
            ->where('status', 1)
            ->whereNotNull('certify_id')
            ->orderByDesc('id')
            ->first();
        if (!$record) {
            return;
        }
        try {
            $this->result($member, ['record_id' => $record->id]);
        } catch (\Exception $e) {
            // 状态刷新失败不阻断页面初始化。
        }
    }

    protected function hasRealname(Member $member): bool
    {
        return (int) $member->is_realname === 1 && !empty($member->realname) && !empty($member->id_card);
    }

    protected function isEnabled(): bool
    {
        return (int) (vk_config('member_config_auth_face_enable') ?? 1) === 1;
    }

    protected function failLimit(): int
    {
        return max(1, (int) (vk_config('member_config_auth_face_fail_limit') ?? 3));
    }

    protected function lockMinutes(): int
    {
        return max(1, (int) (vk_config('member_config_auth_face_lock_minutes') ?? 10000));
    }

    protected function scene(string $scene): string
    {
        if (!in_array($scene, ['withdraw', 'alipay_bind'], true)) {
            throw new GlobalException('不支持的人脸认证场景');
        }
        return $scene;
    }

    protected function failKey(int $memberId, string $scene = 'withdraw'): string
    {
        return 'face_verify:' . $scene . ':fail:' . $memberId;
    }

    protected function lockKey(int $memberId, string $scene = 'withdraw'): string
    {
        return 'face_verify:' . $scene . ':lock:' . $memberId;
    }

    protected function failCount(int $memberId, string $scene = 'withdraw'): int
    {
        return (int) Cache::get($this->failKey($memberId, $scene), 0);
    }

    protected function recordFailure(int $memberId, string $scene = 'withdraw'): void
    {
        $count = $this->failCount($memberId, $scene) + 1;
        Cache::put($this->failKey($memberId, $scene), $count, now()->addMinutes($this->lockMinutes()));
        if ($count >= $this->failLimit()) {
            Cache::put($this->lockKey($memberId, $scene), time() + ($this->lockMinutes() * 60), now()->addMinutes($this->lockMinutes()));
        }
    }

    protected function clearFailures(int $memberId, string $scene = 'withdraw'): void
    {
        Cache::forget($this->failKey($memberId, $scene));
        Cache::forget($this->lockKey($memberId, $scene));
    }

    protected function lockSeconds(int $memberId, string $scene = 'withdraw'): int
    {
        $until = (int) Cache::get($this->lockKey($memberId, $scene), 0);
        if ($until > 0 && $until <= time()) {
            $this->clearFailures($memberId, $scene);
            return 0;
        }
        return max(0, $until - time());
    }
}
