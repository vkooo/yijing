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

use App\Http\Controllers\Admin\BaseController;
use App\Services\Wechat\MediaService;
use EasyWeChat\Kernel\Exceptions\InvalidArgumentException;
use EasyWeChat\Kernel\Exceptions\RuntimeException;
use Illuminate\Http\Request;

class MediaController extends BaseController
{
    public function __construct(MediaService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    /**
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function upload(Request $request): \Illuminate\Http\JsonResponse
    {
        $this->service->uploadMedia($request->input("file"), $request->input("type"));
        return success();
    }

    /**
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function getMediaById($type, $mediaId): \Illuminate\Http\JsonResponse
    {
        return success($this->service->getMediaById($mediaId, $type));
    }
}
