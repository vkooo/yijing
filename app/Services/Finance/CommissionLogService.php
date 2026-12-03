<?php
/*
 * // +----------------------------------------------------------------------
 * // | SgAdmin快速开发前后端分离管理后台（PHP版）
 * // +----------------------------------------------------------------------
 * // | 欢迎阅读学习系统程序代码，建议反馈是我们前进的动力
 * // | 未经许可不能去掉SgAdmin相关版权
 * // | github：https://github.com/vkooo
 * // | 访问官网：https://www.vk7.cc
 * // | SgAdmin团队 版权所有 拥有最终解释权
 * // +----------------------------------------------------------------------
 * // | Author: SgAdmin Team <author: 1013143203@qq.com>
 * // +----------------------------------------------------------------------
 */


namespace App\Services\Finance;

use App\Events\MemberCommissionUpdated;
use App\Events\MemberMoneyUpdated;
use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Models\Member\CommissionLog;
use App\Services\BaseService;
use App\Services\Member\MemberService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;


class CommissionLogService extends BaseService
{
    public function __construct(CommissionLog $model)
    {
        $this->model = $model;
    }

    protected function buildQuery(array $where = [], array $field = ["member.id", "member.mobile", "member.avatar", "member.nickname", "member.realname", 'member_commission_log.*'], string $order = "member_commission_log.id")
    {

        return $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where){
                if (!empty($where['date'])){
                    $startDate = Carbon::parse($where["date"][0])->startOfDay();
                    $endDate = Carbon::parse($where["date"][1])->endOfDay();
                    $query->whereBetween('member_commission_log.created_at', [$startDate, $endDate]);
                }
                if (!empty($where['keyword'])){
                    $keyword = '%' . trim($where['keyword']) . '%';
                    $query->where('member.nickname', 'LIKE', $keyword)
                        ->orwhere(function($query) use($keyword){
                            $query->where('member.realname', 'LIKE', $keyword);
                        })->orwhere(function($query) use($keyword){
                            $query->where('member.mobile', 'LIKE', $keyword);
                        })->orwhere(function($query) use($keyword){
                            $query->where('member.account', 'LIKE', $keyword);
                        })->orwhere(function($query) use($keyword){
                            $query->where('member.email', 'LIKE', $keyword);
                        });
                }
                // 按日期范围过滤
                if (!empty($where['date'])) {
                    $query->whereBetween('member_commission_log.created_at', $where['date']);
                }
                if (!empty($where['status'])) {
                    $query->where('member_commission_log.status', $where['status']);
                }
                if (!empty($where['action'])) {
                    $query->where('member_commission_log.action', $where['action']);
                }
                if (!empty($where['type'])) {
                    $query->where('member_commission_log.type', $where['type']);
                }
                if (!empty($where['member_id'])) {
                    $query->where('member_commission_log.member_id', $where['member_id']);
                }
            })->leftJoin("member", "member.id", "=", "member_commission_log.member_id")
            ->orderByDesc($order);
    }

    /**
     * 获取列表
     * @param array $where
     * @return array
     */
    public function lists(array $where = array()): array
    {
        $result = parent::lists($where);
        foreach ($result["list"] as $value) {
            $member = app(MemberService::class)->getModel()->find($value["source_id"], ["mobile", "avatar", "nickname", "realname"]);
            $value->source_mobile = $member->mobile;
            $value->source_avatar = $member->avatar;
            $value->source_nickname = $member->nickname;
            $value->source_realname = $member->realname;
        }
        $result["actions"] = $this->model->actions();
        return $result;
    }

    /**
     * 划转
     * @param array $input
     * @param array|string[] $field
     */
    public function transfer(array $input)
    {

        $member = $input["member"];
        $amount = $input["amount"];

        if ($amount > $member->commission){
            throw new GlobalException(__('messages.wallet.insufficient_money', ['money' => $member->commission]));
        }

        $lockKey = "transfer_lock_{$member->id}";
        $lock = Redis::set($lockKey, 1, 'NX', 'EX', 30);
        if (!$lock) {
            throw new GlobalException(__('messages.wallet.in_progress'));
        }

        DB::beginTransaction();
        try {

            $params = [
                "memberId"=> $member->id,
                "money"=> abs($amount),
                "type"=> 2,
                "reward_type"=> 7,
            ];
            event(new MemberCommissionUpdated($params));

            $params = [
                "memberId"=> $member->id,
                "money"=> abs($amount),
                "action"=> 13,
                "type"=> 1,
            ];
            event(new MemberMoneyUpdated($params));

            DB::commit();
        }catch (\Exception $exception){
            DB::rollBack();
            \Log::error("划转操作失败" . $exception->getMessage());
            throw new GlobalException($exception->getMessage());
        } finally {
            // 操作完成，释放锁
            Redis::del($lockKey);
        }
    }


}
