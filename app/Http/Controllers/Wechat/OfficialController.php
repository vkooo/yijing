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

namespace App\Http\Controllers\Wechat;

use App\Exceptions\GlobalException;
use App\Http\Controllers\Admin\BaseController;
use App\Services\Wechat\OfficialService;
use Illuminate\Http\Request;

class OfficialController extends BaseController
{
    public function __construct(OfficialService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    /**
     * 自定义公众号菜单
     * @throws GlobalException
     */
    public function publishMenu(): \Illuminate\Http\JsonResponse
    {
        $this->service->publishMenu();
        return success();
    }

    /**
     * 公众号校验文件
     * @throws GlobalException
     */
    public function file(Request $request): \Illuminate\Http\JsonResponse
    {
        $file = $this->service->file($request->file("file"));
        return success($file);
    }
}
