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

use App\Traits\MysqlTable;
use App\Traits\SerializesDates;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use MysqlTable;
    use Notifiable;
    use SoftDeletes;
    use SerializesDates;

    protected $table         = 'user';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    public $timestamps = true;
    protected $hidden = ['password'];

    public function role(){
        return $this->belongsToMany(Role::class, 'user_role','user_id','role_id');
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'account', 'nickname', "avatar", "mobile", "email", 'password', 'status', 'create_id'
    ];

    protected $appends = ["status_text"];

    public function getStatusTextAttribute($value)
    {
        $arr = array(
            1=> "启用",
            2=> "禁用",
        );
        return $arr[$this->status];
    }

    /**
     * 获取会储存到 jwt 声明中的标识
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * 返回包含要添加到 jwt 声明中的自定义键值对数组
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return ['role' => 'admin'];
    }
}
