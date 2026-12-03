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

namespace App\Models\Finance;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChargeRule extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'charge_rule';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $appends = [
       "status_text"
    ];


    protected $fillable = [
        "title",
        'price',
        "give_price",
        "give_score",
        "is_back",
        "back_ratio_price",
        "back_ratio_score",
        "back_fixed_price",
        "back_fixed_score",
        "sort",
        "status",
    ];
}
