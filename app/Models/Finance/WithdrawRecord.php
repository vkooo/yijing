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
use App\Models\Member\Member;
use Illuminate\Database\Eloquent\SoftDeletes;

class WithdrawRecord extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'withdraw_record';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $appends = [
       "status_text",
        "method_text"
    ];

    protected function getStatusTextAttribute($value)
    {
        $arr = array(
            1=> "审核中",
            2=> "已打款",
            3=> "已驳回",
        );
        return $arr[$this->status];
    }

    protected function getMethodTextAttribute($value)
    {
        $arr = array(
            1=> "支付宝",
            2=> "银行卡",
        );
        return $arr[$this->method];
    }

    protected $fillable = [
        "withdraw_rule_id",
        'order_sn',
        'bank_id',
        "member_id",
        "method",
        "real_amount",
        "amount",
        "withdraw_fee",
        "username",
        "ali_account",
        "bank_card",
        "bank_branch",
        "bank_name",
        "remark",
        "handle_at",
        "status",
        "update_id",
    ];

    public function member(){
        return $this->hasOne(Member::class, 'id', 'member_id');
    }
}
