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

use App\Exceptions\GlobalException;
use App\Http\Controllers\Admin\BaseController;
use App\Services\Product\ProductService;

class ProductController extends BaseController
{
    private $messages = [
        'name.required' => '商品名称不能为空',
        'category_id.required' => '商品分类不能为空',
        'pic.required' => '商品封面图不能为空',
        'subtitle.required' => '商品简介不能为空',
        'unit_name.required' => '单位不能为空',
    ];

    public function __construct(ProductService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    /**
     * @throws GlobalException
     */
    public function create(): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'name' => "required",
            'category_id' => 'required',
            "pic" => 'required',
            "unit_name" => 'required',
        ];
        VkValidator($rules, $this->messages);
        return parent::create();
    }
}
