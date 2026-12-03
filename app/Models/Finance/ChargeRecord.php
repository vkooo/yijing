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

class ChargeRecord extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'charge_record';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $appends = [
       "status_text"
    ];

    protected function getStatusTextAttribute($value)
    {
        $arr = array(
            1=> "待付款",
            2=> "已支付",
            3=> "支付失败",
        );
        return $arr[$this->status];
    }

    protected $fillable = [
        "title",
        'env',
        "provider",
        "payment_channel_id",
        "pay_at",
        "charge_rule_id",
        'order_sn',
        "member_id",
        'price',
        "give_price",
        "give_score",
        "agent_price",
        "agent_score",
        "status",
        "ip",
    ];
}
