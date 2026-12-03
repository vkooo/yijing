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

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Admin\BaseController;
use App\Services\System\Auth\SystemRoleService;

class RoleController extends BaseController
{
    private $messages = [
        'name.required' => '角色名称不能为空',
        'name.unique' => '角色已存在',
        'id.required' => 'ID不能为空',
        'id.exists' => '数据不存在',
    ];
    public function __construct(SystemRoleService $roleService)
    {
        parent::__construct();

        $this->service = $roleService;
    }

    public function create(): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'name' => 'required|unique:role,name|max:50',
        ];
        VkValidator($rules, $this->messages);
        return parent::create();
    }
    public function update(): \Illuminate\Http\JsonResponse
    {
        $rules = [];
        $rules['id'] ='required|exists:role,id|numeric';

        if (request('permission')) {
            $rules['permission'] ='required';
        }
        if (request('name')) {
            $rules['name'] ='required|max:50';
        }

        VkValidator($rules, $this->messages);
        return parent::update();
    }

    public function delete($ids = null): \Illuminate\Http\JsonResponse
    {
        $ids = implode(",", array_filter(explode(",", $ids), function($value) {
            return $value != 1;
        }));
        return parent::delete($ids);
    }
}
