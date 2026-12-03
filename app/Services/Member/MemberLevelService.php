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

use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Models\Member\Member;
use App\Models\Member\MemberLevel;
use App\Services\BaseService;
use FormBuilder\Factory\Elm;


class MemberLevelService extends BaseService
{
    public function __construct(MemberLevel $member_level)
    {
        $this->model = $member_level;
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('memberLevelUpdate', ['id' => $id])
            : safe_route('memberLevelCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑等级' : '新增等级');
        $form->setMethod($method);

        $rules = [
            Elm::input("name", "等级名称", $data->name)->required("请填写等级名称")->placeholder('请填写等级名称'),
            Elm::number("level", "等级", $data->level)->required("请填写等级")->placeholder('请填写等级'),
            Elm::number("money", "升级金额", $data->money)->placeholder('请填写升级金额'),
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }


    public function delete($ids)
    {
        if (!Member::whereIn("id", $ids)->first()){
            return parent::delete($ids);
        }else{
            throw new GlobalException("该等级存在会员");
        }
    }
}
