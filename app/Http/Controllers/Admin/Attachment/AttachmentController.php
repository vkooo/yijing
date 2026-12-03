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

namespace App\Http\Controllers\Admin\Attachment;

use App\Http\Controllers\Admin\BaseController;
use App\Services\Attachment\AttachmentService;
use Illuminate\Http\Request;

class AttachmentController extends BaseController
{

    public function __construct(AttachmentService $attachmentService)
    {
        parent::__construct();

        $this->service = $attachmentService;
    }

    public function fileMd5(Request $request){
        return success($this->service->fileMd5($request->input("md5")));
    }

    public function upload(Request $request){
       return success($this->service->upload($request->file("file")));
    }

    public function move(Request $request){
        $this->service->move($request->only(["categoryId", "ids"]));
        return success();
    }
    public function editName(Request $request){
        $this->service->editName($request->only(["name", "id"]));
        return success();
    }

    public function init(Request $request){
        return success($this->service->init((int)$request->input('use_oss', 0) === 1));
    }

    public function callback(Request $request){
        return success($this->service->callback($request->input("data")));
    }
}
