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
use App\Models\Finance\Bankcard;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemberBankcard extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'member_bankcard';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $appends = [
       "status_text"
    ];

    protected $fillable = [
        "member_id",
        "bankcard_id",
        "branch",
        "code",
        "realname",
        "sort",
        "status",
        "mobile",
        "default",
    ];

    public function bankcard(){
        return $this->hasOne(Bankcard::class, 'id', 'bankcard_id');
    }


}
