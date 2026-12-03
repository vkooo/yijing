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

namespace App\Models\Common;

use App\Models\BaseModel;

class Province extends BaseModel
{
    protected $table         = 'province';

    protected $primaryKey    = 'id';

    protected $fillable      = ['id','name','short_name','pinyin','initial','lng','lat','edit'];
    public $timestamps = false;
    public function children()
    {
        return $this->hasMany(\App\Models\Common\City::class,'province_code','code');
    }
}
