<?php

namespace Modules\Kefu\Models;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class KefuMemberRelations extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'kefu_member_relations';		                // 为模型指定表名
    protected $primaryKey    = 'id';

    protected $fillable = [
        'member_id', 'kefu_id' ,'session_id' ,'content' ,'content_type' ,'status'
    ];

    protected $appends = ["status_text"];

    protected function getStatusTextAttribute($value)
    {
        $arr = array(
            1=> "已处理",
            2=> "未处理",
        );
        return $arr[$this->status];
    }

}
