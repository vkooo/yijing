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

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Admin\BaseController;
use App\Services\System\SystemConfigCategoryService;

class SysConfigCategoryController extends BaseController
{
    private $messages = [
        'category_id.required' => '分类不能为空',
        'name.required' => '配置名称不能为空',
        'key.required' => '标识不能为空',
        'key.unique' => '标识已存在',
    ];

    public function __construct(SystemConfigCategoryService $categoryService)
    {
        parent::__construct();
        $this->service = $categoryService;
    }

    public function create(): \Illuminate\Http\JsonResponse
    {
        $rules = [
//            'category_id' => 'required',
            'name' => 'required',
            'key'  => 'required|unique:sys_config_category,key',
        ];
        VkValidator($rules, $this->messages);
        return parent::create();
    }

    public function update(): \Illuminate\Http\JsonResponse
    {
        $id = request()->get('id');
        $rules = [
//            'category_id' => 'required',
            'name' => 'required',
            'key'  => 'required|unique:sys_config_category,key,' . $id,
        ];
        VkValidator($rules, $this->messages);
        return parent::update();
    }
}
