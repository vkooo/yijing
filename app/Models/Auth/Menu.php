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

namespace App\Models\Auth;

use App\Models\BaseModel;

class Menu extends BaseModel
{
    protected $table         = 'menu';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    public $timestamps = true;

    protected $fillable = [
        'title', 'pid',
        'icon', 'path',
        'type', 'component' ,
        'redirect' , 'perms' ,
        'status',
        'is_public',
        'description',
        'noCache',
        "hidden",
        'isFrame',
        "sort",
        'create_id',
        'update_id',
    ];

    protected $appends = ["status_text"];

    public function role(){
        return $this->belongsToMany(\App\Models\Auth\Role::class, 'role_route','route_id','role_id');
    }
}
