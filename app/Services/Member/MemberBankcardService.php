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

use App\ElmForm\VkSelectMember;
use App\Models\Finance\Bankcard;
use App\Models\Member\MemberBankcard;
use App\Services\BaseService;
use App\Services\Finance\BankcardService;
use Carbon\Carbon;
use FormBuilder\Factory\Elm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MemberBankcardService extends BaseService
{
    public function __construct(MemberBankcard $memberBankcard)
    {
        $this->model = $memberBankcard;
    }

    protected function buildQuery(array $where = [], array $field = ['*'], string $order = 'id')
    {
        $query = $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where) {
                // 按照名称进行搜索
                if (!empty($where['keyword'])){
                    $query->where('name', 'LIKE', '%' . trim($where['keyword']) . '%');
                }
                if (!empty($where['status'])){
                    $query->where('status', ($where['status']));
                }
                if (!empty($where['date'])){
                    $query->whereBetween('created_at', $where['date']);
                }
                if (!empty($where['member_id'])){
                    $query->where('member_id', $where['member_id']);
                }
                if (!empty($where['member_ids'])){
                    $query->whereIn('member_id', $where['member_ids']);
                }
                if (!empty($where['bankcard_ids'])){
                    $query->whereIn('bankcard_id', $where['bankcard_ids']);
                }
            });

        if (in_array("sort", $this->model->getFillable())){
            $query->orderByDesc("sort");
        }
        return $query->orderByDesc($order);
    }

    public function lists(array $where = []): array
    {
        $bankcard = app(BankcardService::class)->selectList();

        $result = parent::lists($where);

        $result["list"]->map(function ($item) use ($bankcard){
            foreach ($bankcard as $key => $value) {
                if ($value["id"] == $item->bankcard_id){
                    $item->bankcard = $value->name;
                    $item->icon = $value->icon;
                    $item->bgColor = $value->bgColor;
                    break;
                }
            }
            return $item;
        });

        return array(
            "total"=> $result["total"],
            "list"=> $result["list"],
            "bankcard"=> $bankcard,
        );
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('memberBankcardUpdate', ['id' => $id])
            : safe_route('memberBankcardCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑银行卡' : '新增银行卡');
        $form->setMethod($method);

        $rules = [
            (new VkSelectMember('member_id', '用户'))
                ->setValue($data->member_id)
                ->setRequired('请选择用户'),
            Elm::select("bankcard_id", '银行卡类型：',  (int) $data->parent_id ?? 0)
                ->options(function () use ($isEdit, $data) {
                    return app()->make(BankcardService::class)->selectList()->map(function ($item){
                        $item->label = $item->name;
                        $item->value = $item->id;
                        return $item;
                    })->toArray();
                })
                ->placeholder('请选择银行卡类型'),
            Elm::input("branch", "收款银行支行", $data->branch)->required("请填写收款银行支行")->placeholder('请填写收款银行支行'),
            Elm::input("code", "银行卡号", $data->code)->required("请填写银行卡号")->placeholder('请填写银行卡号'),
            Elm::input("realname", "收款户名", $data->realname)->required("请填写银行卡号")->placeholder('请填写银行卡号'),
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }

    /**
     * 获取用户的默认银行卡
     * @param $member_id
     * @return Builder|Model|MemberBankcard|object|null
     */
    public function getDefault($member_id)
    {
        return $this->model->newQuery()->where("member_id", $member_id)
            ->where('status', 1)
            ->where("default", 1)
            ->first();
    }
}
