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
use App\ElmForm\VkPicturePreview;
use App\Models\Finance\Bankcard;
use App\Services\BaseService;
use FormBuilder\Factory\Elm;

class BankcardService extends BaseService
{
    public function __construct(Bankcard $bankcard)
    {
        $this->model = $bankcard;
    }

    public function buildForm($id = null)
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('financeBankcardUpdate', ['id' => $id])
            : safe_route('financeBankcardCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑银行卡' : '新增银行卡');
        $form->setMethod($method);
        try {


        $rules = [
            Elm::input("name", "银行卡名称", $data->name)->required("请填写银行卡名称")->placeholder('请填写银行卡名称'),
            (new VkPicturePreview('icon', '银行卡图标'))
                ->setValue($data->icon)
                ->setRequired('请上传银行卡图标'),
            Elm::color("bgColor", "背景颜色", $data->bgColor),
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
        ];
        }catch (\Exception $exception){
            var_dump($exception->getMessage());
        }
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }


}
