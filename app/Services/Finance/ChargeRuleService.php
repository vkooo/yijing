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
use App\Models\Finance\ChargeRule;
use App\Services\BaseService;
use FormBuilder\Factory\Elm;

class ChargeRuleService extends BaseService
{
    public function __construct(ChargeRule $model)
    {
        $this->model = $model;
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('financeChargeRuleUpdate', ['id' => $id])
            : safe_route('financeChargeRuleCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑充值规则' : '新增充值规则');
        $form->setMethod($method);

        $rules = [
            Elm::input("title", "标题", $data->title)->required("请填写充值标题")->placeholder('请填写充值标题'),
            Elm::number("price", "金额", $data->price)->required("请填写充值金额")->placeholder('请填写充值金额'),
            Elm::number("give_price", "赠送金额", $data->give_price)->placeholder('请填写赠送金额'),
            Elm::number("give_score", "赠送积分", $data->give_score)->placeholder('请填写赠送积分'),

            Elm::radio('is_back', '是否返佣：',  (int) $isEdit? $data->is_back: 1)->options([
                ['value' => 1, 'label' => '不返佣'],
                ['value' => 2, 'label' => '按比例（%）'],
                ['value' => 3, 'label' => '固定金额'],
            ])->requiredNum()
                ->control([
                    [
                        'value' => 2,
                        'rule' => [
                            Elm::number("back_ratio_price", "佣金比例", (int) $data->back_ratio_price)->placeholder('请填写佣金比例'),
                            Elm::number("back_ratio_score", "积分比例",(int) $data->back_ratio_score)->placeholder('请填写积分比例'),
                        ]
                    ],
                    [
                        'value' => 3,
                        'rule' => [
                            Elm::number("back_fixed_price", "固定佣金", $data->back_fixed_price)->placeholder('请填写固定佣金'),
                            Elm::number("back_fixed_score", "固定积分", $data->back_fixed_score)->placeholder('请填写固定积分'),
                        ]
                    ]
                ]),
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
