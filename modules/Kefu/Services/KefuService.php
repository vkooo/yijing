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


use App\ElmForm\VkPicturePreview;
use App\ElmForm\VkSelectMember;
use App\Exceptions\GlobalException;
use App\Services\BaseService;
use App\Services\Finance\BankcardService;
use FormBuilder\Factory\Elm;
use GatewayClient\Gateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Kefu\Models\Kefu;
use Modules\Kefu\Models\KefuMessages;
use Modules\Kefu\Models\KefuMemberRelations;
use Ramsey\Uuid\Uuid;

class KefuService extends BaseService
{

    private $kefuMessages;

    private $kefuRelations;

    public function __construct(Kefu $model, KefuMemberRelations $kefuRelations, KefuMessages $kefuMessages)
    {
        $this->model = $model;
        $this->kefuRelations = $kefuRelations;
        $this->kefuMessages = $kefuMessages;
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('kefuUpdate', ['id' => $id])
            : safe_route('kefuCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑客服' : '新增客服');
        $form->setMethod($method);

        $password = Elm::password("password", "客服密码")->showPassword(true)->placeholder('请填写客服密码');
        if (!$isEdit){
            $password->required("请填写客服密码");
        }


        $rules = [
            Elm::input("name", "客服名称", $data->name)->required("请填写客服名称")->placeholder('请填写客服名称'),
            (new VkPicturePreview('avatar', '客服头像'))->setProps([
                "value"=> $data->avatar ?? "",
                "required"=> false,
            ])->setValidate("请上传客服头像", false),
            Elm::input("account", "客服账户", $data->account)->required("请填写客服账户")->placeholder('请填写客服账户'),
            $password,
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }

    public function create(array $params){
        $params["password"] = \Hash::make($params["password"]);

        return parent::create($params);
    }

    public function update(array $params){

        if ($this->model
            ->where("id", "<>", $params["id"])
            ->where("account", $params["account"])
            ->exists()) throw new GlobalException("账号已存在，不可重复添加");
        if(!empty($params['password'])){
            $params['password'] = Hash::make($params['password']);
        }else{
            unset($params['password']);
        }
        return parent::update($params);
    }

    /**
     * 用户初始化链接客服
     * @param array $params
     * @return array|void
     * @throws GlobalException
     */
    public function memberInit(array $params)
    {
        kefu_is_open_socket();

        $member_id = $params["req_member_id"];

        // 获取最后聊天的客服
        $relations = $this->kefuRelations
            ->where("member_id", $member_id)
            ->latest()
            ->select(["kefu_id", "session_id"])
            ->first();

        if ($relations["kefu_id"]){
            // 如果在线继续当前客服 或者发送时候没有sessionid
            if (kefu_is_online("kefu:{$relations["kefu_id"]}") || $params["kefu_not_online"]){
                $kefu = $this->model->where("id", $relations["kefu_id"])->where("status", 1)->first();

                return array(
                    "kefu"=> $kefu,
                    "session_id" => $relations["session_id"],
                );
            }

        }
        // 获取所有客服
        $kefu_ids = $this->model->where("status", 1)->pluck("id");
        if (!$params["kefu_not_online"]){
            $kefu_ids = $kefu_ids->filter(function ($id){
                return kefu_is_online("kefu:{$id}");
            });
        }

        if ($kefu_ids->isEmpty()) throw new GlobalException("暂时没有在线客服，请稍后再试");

        $subQuery = DB::table('kefu_member_relations as kmr')
            ->select('kmr.kefu_id', DB::raw('COUNT(*) as session_count'))
            ->groupBy('kmr.kefu_id');

        $kefu = $this->model
            ->leftJoinSub($subQuery, 't', 'kefu.id', '=', 't.kefu_id')
            ->select('kefu.*', 't.session_count')
            ->whereIn('kefu.id', $kefu_ids)
            ->where('kefu.status', 1)
            ->orderBy('session_count', 'asc')
            ->first();

        $relations = $this->kefuRelations
            ->where("member_id", $member_id)
            ->where("kefu_id", $kefu->id)
            ->latest()
            ->select(["kefu_id", "session_id"])
            ->first();
        if ($relations){
            return array(
                "kefu"=> $kefu,
                "session_id" => $relations["session_id"],
            );
        }

        $sessionId = Uuid::uuid4()->toString();

        $this->kefuRelations->vkCreate([
            "kefu_id" => $kefu->id,
            "session_id" => $sessionId,
            "member_id" => $member_id,
        ]);

        return array(
            "kefu"=> $kefu,
            "session_id" => $sessionId,
        );
    }

    /**
     * 根据用户id获取消息列表
     * @param int $member_id
     * @return array
     */
    public function history(int $member_id): array
    {

        $session_ids = $this->kefuRelations->where("member_id", $member_id)
            ->pluck("session_id");

        $query = $this->kefuMessages
            ->whereIn("session_id", $session_ids)
            ->where(function ($query) {
                $conversation_id = request("conversation_id");
                if (!empty($conversation_id)){
                    $query->where("id", "<", $conversation_id);
                }
            });

        $total = $query->count();
        $list = $query
            ->orderByDesc("id")
            ->limit(LIMIT)
            ->get()
            ->sortBy('id')
            ->values()->all();

        return array(
            "total"=> $total,
            "list"=> $list,
        );
    }

    /**
     * 用户主动给客服发消息
     * @param array $params
     * @return true
     * @throws GlobalException
     */
    public function send(array $params)
    {
        kefu_is_open_socket();

        $member_id = $params["req_member_id"];
        $contentType = $params["content_type"];
        $session_id = $params["session_id"];
        $content = $params["content"];
//        var_dump($session_id);die;
        if (empty($session_id)){
            $params["kefu_not_online"] = true;
            $init = $this->memberInit($params);
            $session_id = $init["session_id"];
        }

        $relations = $this->kefuRelations
            ->where("session_id", $session_id)
            ->select(["id", "kefu_id"])
            ->first();
        if (empty($relations))
            throw new GlobalException("用户未分配客服");

        $relations->content = $content;
        $relations->content_type = $contentType;
        $relations->status = 2;
        $relations->save();
        $this->kefuMessages->vkCreate([
            "member_id" => $member_id,
            "sender_type"=> 1,
            "content_type"=> $contentType,
            "kefu_id" => $relations->kefu_id,
            "session_id"=> $session_id,
            "content"=> $content,
        ]);

        kefu_send_to_uid("kefu:{$relations->kefu_id}", [
            "channel"=> "kefu",
            "mode"=> "RECEIVE_MEMBER_MSG", // 指定给客服发送消息类型
            "sender_type"=> 1,
            "content_type"=> $contentType,
            "member_id"=> $member_id,
            "kefu_id"=> $relations->kefu_id,
            "session_id"=> $session_id,
            "content"=> $content,
            "created_at"=> date("Y-m-d H:i:s"),
            "member"=> request()->member
        ]);
        return true;
    }


    public function relationsLists($input){
        $query = $this->kefuRelations
            ->select("member.*")
            ->leftJoin("member", "member.id", "=", "kefu_member_relations.member_id")
            ->where("kefu_member_relations.kefu_id", $input['kefu_id']);

        $total = $query->count();

        $result = pageOffset($query);

        $list = $result->orderByDesc('kefu_member_relations.id')->get();
        return array(
            "total"=> $total,
            "list"=> $list
        );
    }


    public function relationsHistory($input){
        $query = $this->kefuMessages
            ->where("member_id", $input['member_id'])
            ->with(["member"=> function ($query) {
                $query->select(["id", "nickname", "mobile", "avatar", "status"]);
            }, "kefu"=> function ($query) {
                $query->select(["id", "name", "avatar", "status"]);
            }]);

        $total = $query->count();
        $result = pageOffset($query);

        $list = $result->orderByDesc('id')->get();
        return array(
            "total"=> $total,
            "list"=> $list
        );
    }
}
