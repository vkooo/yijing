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

namespace Modules\Kefu\Http\Controllers\Api;


use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\Request;
use Modules\Kefu\Services\KefuService;

class KefuController extends ApiController
{
    private $messages = [
        "session_id.required" => 'session_id不能为空',
        "content.required" => '消息不能为空',
        "content_type.required" => '消息类型不能为空',
    ];

    public function __construct(KefuService $service)
    {
        parent::__construct();

        $this->service = $service;
    }


    public function init(Request $request)
    {
        return success($this->service->memberInit($request->input()));
    }


    public function history(Request $request)
    {
        return success($this->service->history($request->input("req_member_id")));
    }


    public function send(Request $request)
    {
        $rules = [
//            "session_id"  => "required",
            'content' => "required",
            'content_type' => "required",
        ];
        VkValidator($rules, $this->messages);

        return success($this->service->send($request->input()));
    }
}
