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

namespace Modules\Kefu\Http\Controllers\Admin;


use App\Http\Controllers\Admin\BaseController;
use Illuminate\Http\Request;
use Modules\Kefu\Services\KefuService;

class KefuController extends BaseController
{

    private $messages = [
        "account.required" => '账号不能为空',
        'account.unique' => '账号已存在',
        'password.required' => '密码不能为空',
    ];

    public function __construct(KefuService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    public function create(): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'account' => "required|unique:kefu,account",
            'password' => 'required',
        ];
        VkValidator($rules, $this->messages);

        return success(parent::create());
    }

    public function relationsLists(Request $request): \Illuminate\Http\JsonResponse
    {
        return success($this->service->relationsLists($request->input()));
    }

    public function relationsHistory(Request $request): \Illuminate\Http\JsonResponse
    {
        return success($this->service->relationsHistory($request->input()));
    }
}
