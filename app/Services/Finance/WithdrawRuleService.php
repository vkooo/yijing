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

use App\Exceptions\Exception;
use App\Models\Finance\WithdrawRule;
use App\Services\BaseService;
use FormBuilder\Factory\Elm;

class WithdrawRuleService extends BaseService
{
    public function __construct(WithdrawRule $model)
    {
        $this->model = $model;
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('financeWithdrawRuleUpdate', ['id' => $id])
            : safe_route('financeWithdrawRuleCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑标签' : '新增标签');
        $form->setMethod($method);

        $rules = [
            Elm::input("title", "标题", $data->name)->required("请填写提现名称")->placeholder('请填写提现名称'),
            Elm::input("price", "金额", $data->price)->type("number")->required("请填写提现金额")->placeholder('请填写提现金额'),
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }

}
