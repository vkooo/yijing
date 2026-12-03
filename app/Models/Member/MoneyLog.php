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

namespace App\Models\Member;

use App\Models\BaseModel;

class MoneyLog extends BaseModel
{
    protected $table         = 'member_money_log';		                // 为模型指定表名
    protected $primaryKey    = 'id';

    protected $fillable = [
        'member_id', 'action', "order_id", 'type', 'money', 'before', 'after', 'memo', "create_id"
    ];

    protected $appends = [
        "action_text"
    ];

    public function actions()
    {
        $arr = array(
            array(
                "label"=> "系统转入",
                "value"=> 1
            ),
            array(
                "label"=> "系统扣除",
                "value"=> 2
            ),
            array(
                "label"=> "拉新用户奖励",
                "value"=> 3
            ),
        );
        return $arr;
    }

    protected function getActionTextAttribute($value)
    {
        $arr = array_column($this->actions(), "label", "value");
        return $arr[$this->action];
    }

    public function member(){
        return $this->hasOne(Member::class, 'id', 'member_id');
    }
}
