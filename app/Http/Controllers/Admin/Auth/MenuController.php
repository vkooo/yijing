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
use App\Services\System\Auth\SystemMenuService;

class MenuController extends BaseController
{
    private $messages = [
        'title.required' => '菜单名称不能为空',
        'pid.required' => '上级菜单不能为空',
        'pid.exists' => '上级菜单不能存在',
        'type.required' => '类型不能为空',
        'type.numeric' => '类型错误',
        'type.in' => '类型错误',
        'path.required' => '路由不能为空',
        'path.unique' => '路由已存在',
        'perms.unique' => '权限标识已存在',
    ];
    public function __construct(SystemMenuService $menuService)
    {
        parent::__construct();
        $this->service = $menuService;
    }
    public function create(): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'title' => 'required|max:50',
            'type' => 'required|numeric|in:1,2,3',
        ];
        if (request('pid')) {
            $rules['pid'] ='required|numeric|exists:menu,id';
        }
        if (request('type') == 2){
            $rules['path'] ='required|unique:menu,path|max:50';
        }
        if (request('perms')) {
            $rules['perms'] ='unique:menu,perms';
        }

        VkValidator($rules, $this->messages);
        return parent::create();
    }
    public function update(): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'title' => 'required|max:50',
            'type' => 'required|numeric|in:1,2,3',
            'id' => 'required|exists:menu,id|numeric',
        ];
        if (request('pid')) {
            $rules['pid'] = 'required|numeric|exists:menu,id';
        }
        if (in_array(request('type'),[1, 2])){
            $rules['path'] = 'required|max:50';
        }
        VkValidator($rules, $this->messages);
        return parent::update();
    }
}
