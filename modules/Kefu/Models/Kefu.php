<?php

namespace Modules\Kefu\Models;
use App\Models\BaseModel;
use App\Traits\MysqlTable;
use App\Traits\SerializesDates;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Kefu extends Authenticatable implements JWTSubject
{
    use SoftDeletes;
    use MysqlTable;
    use SerializesDates;

    protected $table         = 'kefu';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $hidden = ['password'];

    protected $appends = [
        "status_text",
        "online_text",
    ];

    protected $fillable = [
        'name', 'avatar', 'account', 'password', 'status', 'create_id'
    ];

    protected function getStatusTextAttribute($value): string
    {
        $arr = array(
            1=> "启用",
            2=> "禁用",
        );
        return $arr[$this->status];
    }

    protected function getOnlineTextAttribute($value): string
    {
        $is_online = kefu_is_online("kefu:{$this->id}");
        return $is_online? '在线': '离线';
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return ['role' => 'ser_kefu'];
    }
}
