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
use App\Services\System\SystemConfigService;
use Illuminate\Http\Request;

class SysConfigController extends BaseController
{
    private $messages = [
        'name.required' => '配置名称不能为空',
        'key.required' => '标识不能为空',
        'key.unique' => '标识已存在',
        'type.required' => '类型不能为空',
        'key.exists' => '标识不存在',
    ];

    public function __construct(SystemConfigService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    public function create(): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'name' => 'required',
            'key'  => 'required|unique:sys_config,key',
            'type' => 'required',
        ];
        VkValidator($rules, $this->messages);
        return parent::create();
    }

    public function update(): \Illuminate\Http\JsonResponse
    {
        $id = request()->get('id');
        $rules = [
            'name' => 'required',
            'key'  => 'required|unique:sys_config,key,' . $id,
        ];
        VkValidator($rules, $this->messages);
        return parent::update();
    }

    public function getConfig($key, Request $request): \Illuminate\Http\JsonResponse
    {
        return success($this->service->getConfig($key, $request->input()));
    }

    public function updateConfig(Request $request): \Illuminate\Http\JsonResponse
    {
        return success($this->service->updateConfig($request->except("user", "req_user_id", "key")));
    }
}
