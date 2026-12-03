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

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Admin\BaseController;
use App\Services\Product\ProductCategoryService;

class CategoryController extends BaseController
{
    public function __construct(ProductCategoryService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    public function lists(): \Illuminate\Http\JsonResponse
    {
        return success($this->service->lists());
    }

}
