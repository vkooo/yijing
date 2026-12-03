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

use FormBuilder\Factory\Elm;

/**
 * 自定义上传文件
 */
class VkUploadFile extends BaseFormComponent
{
    protected $defaultProps = [
        'maxCount' => 1,
        'accept' => '',
        'valueField' => 'full_url',
        'required' => false,
        'useOss' => false,
    ];

    /** @return static */
    public function setUseOss($useOss = true): VkUploadFile
    {
        $this->props['useOss'] = (bool)$useOss;
        return $this;
    }

    public function createValidate()
    {
        return (int)($this->props['maxCount'] ?? 1) > 1
            ? Elm::validateArr()
            : Elm::validateStr();
    }
}
