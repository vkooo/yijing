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

namespace App\Services\Product;


use App\Exceptions\Exception;
use App\Models\Product\ProductCategory;
use App\Models\Product\ProductDescription;
use App\Services\BaseService;


class ProductDescService extends BaseService
{
    protected $category;
    public function __construct(ProductDescription $description, ProductCategory $category)
    {
        $this->model = $description;
        $this->category = $category;
    }

    public function findById($id = null, array $field = array("*"))
    {
        $result["data"] = parent::findById($id);
        $result["categorys"] = app(ProductCategoryService::class)->selectList([
            "status"=> 1,
        ]);
        $result["category_ids"] = $this->model->stringToIntvalToJArr($result["data"]->category_ids);

        return $result;
    }
}
