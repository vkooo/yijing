<?php

namespace Modules\Commission\Models;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommissionLevel extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'commission_level';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $appends = [
        "status_text"
    ];

    protected $fillable = [
        'name', 'level', 'commission1', 'commission2', 'commission3', 'status', 'create_id'
    ];
}
