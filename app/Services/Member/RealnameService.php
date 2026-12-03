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

namespace App\Services\Member;

use App\ElmForm\VkPicturePreview;
use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Models\Member\Member;
use App\Models\Member\MemberRealname;
use App\Services\BaseService;
use FormBuilder\Factory\Elm;
use Illuminate\Support\Facades\DB;

class RealnameService extends BaseService
{
    public function __construct(MemberRealname $memberRealname)
    {
        $this->model = $memberRealname;
    }

    protected function buildQuery(array $where = [], array $field = ["member_realname.*", "member.avatar", "member.nickname"], string $order = 'member_realname.id')
    {
        $result = $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where){
                // 按照名称进行搜索
                if (!empty($where['keyword'])){
                    $name = '%' . trim($where['keyword']) . '%';
                    $query->where('member.nickname', 'LIKE', $name)
                        ->orWhere('member.realname', 'LIKE', $name)
                        ->orWhere('member.idcard', 'LIKE', $name);
                }
            })
            ->where(function($query) use ($where){
                if (!empty($where['date'])){
                    $query->whereBetween('member_realname.created_at', $input['date']);
                }
                if (!empty($where['status'])){
                    $query->where('member_realname.status', $where['status']);
                }
            })
            ->leftJoin("member", "member.id", "=", "member_realname.member_id")
            ->orderByDesc($order);
        return $result;
    }

    public function findById($id = null, array $field = array("*"))
    {
        return $this->model->newQuery()->with("member")->find($id);
    }

    public function update(array $params)
    {
        parent::update($params);
        $arr = [];
        $arr["is_realname"] = 0;
        if ($params["status"] == 2){
            $arr["is_realname"] = 1;
            $arr["realname"] = $params["realname"];
            $arr["id_card"] = $params["idcard"];
        }
        Member::where("id", $params["member_id"])->update($arr);
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('memberRealnameUpdate', ['id' => $id])
            : safe_route('memberRealnameCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑实名认证' : '新增实名认证');
        $form->setMethod($method);

        $rules = [
            Elm::input("realname", "真实姓名", $data->realname ?? '')->required("请填写真实姓名")->placeholder('请填写真实姓名'),
            Elm::input("idcard", "身份证号", $data->idcard ?? '')->required("请填写身份证号")->placeholder('请填写身份证号'),
            (new VkPicturePreview('front_card', '身份证正面'))
                ->setValue($data->front_card),
            (new VkPicturePreview('back_card', '身份证反面'))
                ->setValue($data->back_card),
            Elm::input("remark", "原因", $data->remark ?? '')->type('textarea')->placeholder('驳回时请填写原因'),
            Elm::radio('status', '状态：',  (int) ($data->status ?? 1))->options([
                ['value' => 1, 'label' => '待审核'],
                ['value' => 2, 'label' => '通过'],
                ['value' => 3, 'label' => '驳回'],
            ])->requiredNum(),
        ];
        $form->setRule($rules);
        return form_to_build($form);
    }

    public function delete($ids)
    {
        if (!is_array($ids)){
            $ids = explode(",", $ids);
        }
        DB::beginTransaction();
        try {
            $this->model->whereIn('id', $ids)->delete();
            Member::whereIn('id', $ids)->update([
                'is_realname' => 0,
                "realname" => null,
                "id_card" => null,
            ]);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }
    }
}
