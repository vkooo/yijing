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

class ProductDescription extends BaseModel
{
    protected $table         = 'product_description';

    protected $primaryKey    = 'id';

    protected $fillable      = [
        'id', 'category_ids',
        'name', 'content', "sort", "status"
    ];

    protected $appends = ["status_text"];


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {

            $data->category_ids = arr_concat_with_commas($data->category_ids);
        });

        static::updating(function ($data){
            $data->category_ids = arr_concat_with_commas($data->category_ids);
        });
    }

}
