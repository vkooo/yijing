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

namespace Modules\Kefu\Http\Controllers\Ser;


use App\Exceptions\GlobalException;
use App\Http\Controllers\Admin\BaseController;
use App\Services\Attachment\AttachmentService;
use Illuminate\Http\Request;
use Modules\Kefu\Services\KefuService;
use Modules\Kefu\Services\KefuLexiconService;
use Modules\Kefu\Services\SerKefuService;

class ChatController extends BaseController
{

    private $messages = [
        "member_id.required" => '用户id不能为空',
        "session_id.required" => 'session_id不能为空',
        "content_type.required" => '消息类型不能为空',
    ];


    public function __construct(SerKefuService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    public function init(Request $request)
    {
        $rules = [
            'member_id' => "required",
        ];
        VkValidator($rules, $this->messages);

        return success($this->service->init($request->input()));
    }

    public function send(Request $request)
    {
        $rules = [
            "session_id"  => "required",
            'content_type' => "required",
        ];
        VkValidator($rules, $this->messages);

        return success($this->service->send($request->input()));
    }

    /**
     * @throws GlobalException
     */
    public function upload(Request $request): \Illuminate\Http\JsonResponse
    {
        $upload = app(AttachmentService::class)->upload($request->file("file"));
        return success($upload);
    }

    public function history(Request $request)
    {
        return success(app(KefuService::class)->history($request->input("member_id")));
    }

    public function quickMessages(Request $request): \Illuminate\Http\JsonResponse
    {
        return success(app(KefuLexiconService::class)->quickMessages(
            max(1, (int) $request->input('page', 1))
        ));
    }
}
