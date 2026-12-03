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

namespace App\Models\Product;

use App\Models\BaseModel;

class ProductAttrValue extends BaseModel
{
    protected $table         = 'product_attr_value';

    protected $primaryKey    = 'id';

    protected $fillable      = [
        'id', 'product_id',
        'sku', 'detail', 'stock', "stock_warning", "sales", "pic", "spec_no", "barcode",
        "sell_price", "cost_price", "market_price", "svip_price",
        "weight", "volume", "give_score"
    ];

    protected $casts = [
        "detail"=> "array"
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {

            if (is_array($data->detail)){
                $data->detail = json_encode($data->detail);
            }
            if (is_array($data->svip_price)){
                $data->svip_price = json_encode($data->svip_price);
            }

            return $data;
        });
    }
}
