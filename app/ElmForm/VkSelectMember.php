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

namespace App\ElmForm;

use App\Models\Member\Member;
use FormBuilder\Factory\Elm;

/**
 * 选择用户
 */
class VkSelectMember extends BaseFormComponent
{
    protected $defaultProps = [
        'required' => false,
        'member' => null,
    ];

    protected function onValueChanged($value)
    {
        $memberId = (int)$value;
        if ($memberId <= 0) {
            $this->props['member'] = null;
            return;
        }

        $this->value = $memberId;
        $this->props['member'] = Member::query()
            ->select(['id', 'nickname', 'avatar', 'realname', 'mobile'])
            ->find($memberId);
    }

    public function createValidate()
    {
        return Elm::validateNum();
    }
}
