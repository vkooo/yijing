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
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'product';

    protected $primaryKey    = 'id';

    protected $dates = ["deleted_at"];

    protected $fillable      = [
        'id', 'category_id', "spec_type",
        'name', 'pic', 'pics', "subtitle", "video", "unit_name",
        "detail", "share_name", "share_pic", "share_desc",
        "commission_set", "commissiondata1", "commissiondata2", "commissiondata3", "commissiondata4",
        "ficti", "sales", "product_no", "barcode",
        "once_min_count", "once_max_count", "max_count",
        "browse", "reply_count", "rate",
        "show_condition_ids", "buy_condition_ids", "buy_condition", "guarantee_ids", "group_ids",
        "sell_price", "cost_price", "market_price", "svip_price", "open_svip_price", "give_score",
        "stock", "stock_warning", "status", "sort", "no_permission", "no_permission_path"
    ];

    protected $casts = [
        "commissiondata1"=> "array",
        "commissiondata2"=> "array",
        "commissiondata3"=> "array",
        "commissiondata4"=> "array",
        "svip_price"=> "array",
        "pics"=> "array",
    ];

    protected $appends = [
        "status_text",
    ];

    protected function getStatusTextAttribute($value)
    {
        $arr = array(
            1=> "上架",
            2=> "下架",
        );
        return $arr[$this->status];
    }

    public function formartSvipPrice($member_levels, $item){
        $svip_price = [];

        foreach ($member_levels as $level){
            $svip_price[$level->id] = $item["svip_price{$level->id}"];
        }
        return $svip_price;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($data) {

            $data->category_id = end($data->category_id);

            $data->show_condition_ids = arr_concat_with_commas($data->show_condition_ids);
            $data->buy_condition_ids = arr_concat_with_commas($data->buy_condition_ids);
            $data->guarantee_ids = arr_concat_with_commas($data->guarantee_ids);
            $data->group_ids = arr_concat_with_commas($data->group_ids);


            return $data;
        });

        static::updating(function ($data){


            $data->show_condition_ids = arr_concat_with_commas($data->show_condition_ids);
            $data->buy_condition_ids = arr_concat_with_commas($data->buy_condition_ids);
            $data->guarantee_ids = arr_concat_with_commas($data->guarantee_ids);
            $data->group_ids = arr_concat_with_commas($data->group_ids);

        });
    }
}
