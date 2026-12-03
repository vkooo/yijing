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

namespace Modules\Kefu\Services;


use App\Events\UserEvent;
use App\Exceptions\GlobalException;
use App\Models\Member\MemberTag;
use App\Services\BaseService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Kefu\Models\Kefu;
use Modules\Kefu\Models\KefuMemberRelations;
use Modules\Kefu\Models\KefuMessages;
use Tymon\JWTAuth\Facades\JWTAuth;

class SerKefuService extends BaseService
{

    protected $relations;
    protected $kefuMessages;

    public function __construct(Kefu $model, KefuMemberRelations $relations, KefuMessages $kefuMessages)
    {
        $this->model = $model;
        $this->relations = $relations;
        $this->kefuMessages = $kefuMessages;
    }

    public function memberLists($input)
    {
        $keyword = trim($input['keyword'] ?? '');
        $query = $this->relations
            ->select([
                "member.*",
                "kefu_member_relations.updated_at as lastMessageTime",
                "kefu_member_relations.content as lastMessage",
                "kefu_member_relations.content_type as lastMessageType",
                "kefu_member_relations.session_id",
            ])
            ->leftJoin("member", "member.id", "=", "kefu_member_relations.member_id")
            ->where("kefu_member_relations.kefu_id", $input['req_kefu_id'])
            ->where(function($query) use ($keyword) {
                if ($keyword !== '') {
                    $query->where('member.nickname', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('member.realname', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('member.mobile', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('member.account', 'LIKE', '%' . $keyword . '%');
                }
            });

        $total = $query->count();

        $list = pageOffset($query->orderByDesc('kefu_member_relations.id'))->get();
        $tagsByMember = MemberTag::query()
            ->whereIn('member_id', $list->pluck('id')->all())
            ->orderBy('id')
            ->get(['member_id', 'name'])
            ->groupBy('member_id');

        $list->each(function ($item) use ($tagsByMember) {
            $item->is_online = kefu_is_online("member:{$item->id}");
            $item->tags = isset($tagsByMember[$item->id])
                ? $tagsByMember[$item->id]->pluck('name')->values()->all()
                : [];
            $item->lastMessage = $this->formatMessagePreview(
                $item->lastMessage,
                (int)($item->lastMessageType ?: 1)
            );
        });

        return array("total"=> $total, "list"=> $list, "page"=> PAGE, "limit"=> LIMIT);
    }

    /**
     * 更新客服工作台中的用户标签。
     *
     * @throws GlobalException
     */
    public function updateMemberTags(array $input): array
    {
        $memberId = (int)($input['member_id'] ?? 0);
        $kefuId = (int)($input['req_kefu_id'] ?? 0);

        $hasRelation = $this->relations
            ->where('member_id', $memberId)
            ->where('kefu_id', $kefuId)
            ->exists();
        if (!$hasRelation) {
            throw new GlobalException('该用户未分配给你');
        }

        $tags = $this->normalizeMemberTags($input['tags'] ?? []);
        DB::transaction(function () use ($memberId, $kefuId, $tags) {
            $tagQuery = MemberTag::query()->where('member_id', $memberId);
            if (empty($tags)) {
                $tagQuery->delete();
                return;
            }

            $tagQuery->whereNotIn('name', $tags)->delete();
            foreach ($tags as $tag) {
                MemberTag::query()->firstOrCreate(
                    ['member_id' => $memberId, 'name' => $tag],
                    ['kefu_id' => $kefuId]
                );
            }
        });

        return ['tags' => $tags];
    }

    protected function normalizeMemberTags($tags): array
    {
        if (!is_array($tags)) {
            throw new GlobalException('用户标签格式错误');
        }

        $result = [];
        foreach ($tags as $tag) {
            if (!is_scalar($tag)) {
                continue;
            }

            $tag = trim((string)$tag);
            if ($tag === '') {
                continue;
            }
            $length = function_exists('mb_strlen') ? mb_strlen($tag, 'UTF-8') : strlen($tag);
            if ($length > 20) {
                throw new GlobalException('单个标签不能超过20个字');
            }

            $result[$tag] = $tag;
            if (count($result) > 10) {
                throw new GlobalException('每个用户最多设置10个标签');
            }
        }

        return array_values($result);
    }

    public function init($input)
    {
        $session_id = $this->relations
            ->where("member_id", $input["member_id"])
            ->where("kefu_id", $input["req_kefu_id"])
            ->value("session_id");
        if (!$session_id) throw new GlobalException("该用户未分配给你");

        $resMsg = app(KefuService::class)->history($input["member_id"]);

        return array(
            "total"=> $resMsg["total"],
            "list"=> $resMsg["list"],
            "session_id"=> $session_id,
        );
    }

    /**
     * 客服给用户回复消息
     * @param array $params
     * @return true
     * @throws GlobalException
     */
    public function send(array $params)
    {
        kefu_is_open_socket();

        $kefu_id = $params["req_kefu_id"];
        $contentType = $params["content_type"];
        $session_id = $params["session_id"];
        $content = $params["content"];

        $relations = $this->relations
            ->where("session_id", $session_id)
            ->select(["id", "kefu_id", "member_id"])
            ->first();
        if (empty($relations))
            throw new GlobalException("客服未分配此用户");

        $relations->content = $content;
        $relations->content_type = $contentType;
        $relations->status = 1;
        $relations->save();

        $this->kefuMessages->vkCreate([
            "member_id" => $relations->member_id,
            "sender_type"=> 2,
            "content_type"=> $contentType,
            "kefu_id" => $kefu_id,
            "session_id"=> $session_id,
            "content"=> $content,
        ]);

        kefu_send_to_uid("member:{$relations->member_id}", [
            "channel"=> "kefu",
            "mode"=> "RECEIVE_KEFU_MSG", // 指定给用户发送消息类型
            "sender_type"=> 2,
            "content_type"=> $contentType,
            "member_id"=> $relations->member_id,
            "kefu_id"=> $kefu_id,
            "session_id"=> $session_id,
            "content"=> $content,
            "created_at"=> date("Y-m-d H:i:s"),
        ]);
        return true;
    }

    protected function formatMessagePreview($content, int $contentType): string
    {
        if ($contentType === 2) {
            return "[图片]";
        }

        if ($contentType !== 3) {
            return (string)$content;
        }

        $data = json_decode((string)$content, true);
        if (!is_array($data)) {
            return (string)$content;
        }

        $text = $data["text"] ?? "";
        $imageCount = isset($data["images"]) && is_array($data["images"]) ? count($data["images"]) : 0;
        $imageText = $imageCount > 0 ? "[{$imageCount}张图片]" : "";

        return trim($text . " " . $imageText);
    }

    public function login(array $input)
    {
        $account = $input["account"];
        $password = $input["password"];
//        validMobile($account)? "mobile":;

        $kefu = $this->model->whereAccount($account)->first();
        if (!$kefu){
            throw new GlobalException("账号不存在");
        }
        $check = Hash::check($password, $kefu->password);
        if (!$check){
            throw new GlobalException("密码不正确");
        }
        $kefu = $this->info($kefu);

        $token = JWTAuth::fromUser($kefu);
        $kefu->token = $token;

        return $kefu;
    }

    public function info($kefu){
        $kefu = $this->model->find($kefu->id);
        Cache::put("kefu:" . $kefu->id, $kefu);
        return $kefu;
    }


    public function logout()
    {
        Cache::delete("kefu:" . request("req_kefu_id"));
        JWTAuth::setToken(request()->header("KefuAuthToken"))->invalidate();
    }

}
