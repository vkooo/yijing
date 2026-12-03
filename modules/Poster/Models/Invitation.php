<?php

namespace Modules\Poster\Models;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invitation extends BaseModel
{

    protected $table         = 'poster_invitation';		                // 为模型指定表名
    protected $primaryKey    = 'id';

    protected $fillable = [
        'name', "bg", "bg_width", "bg_height", "bg_color", 'items', 'default',
    ];

    protected $casts = [
        "items"=> "array"
    ];

}
