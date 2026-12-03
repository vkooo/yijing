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
use App\Services\BaseService;


class ProductCategoryService extends BaseService
{
    public function __construct(ProductCategory $productCategory)
    {
        $this->model = $productCategory;
    }

    public function lists(array $where = array(), array $field = ["*"]): array
    {
        return get_trees(parent::selectList($where, $field)->toArray());
    }

    public function findById($id = null, array $field = array("*"))
    {
        $result = array();
        if ($id){
            $result["data"] = parent::findById($id);
        }
        $categorys = $this->model->newQuery()
            ->where(function ($query) use ($id){
                $query->where("status", 1);
                if ($id){
                    $query->where("id", "<>", $id);
                }
            })
            ->orderBy("sort")
            ->orderBy("id")
            ->get();
        $categorys->prepend([
            "id"=> 0,
            "name"=> "主类目",
            "children"=> array()
        ]);

        $result["categorys"] = $categorys;
        return $result;
    }

}
