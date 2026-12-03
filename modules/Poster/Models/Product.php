<?php

namespace Modules\Poster\Models;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends BaseModel
{

    protected $table         = 'poster_product';		                // 为模型指定表名
    protected $primaryKey    = 'id';

    protected $fillable = [
        'name', "bg", 'items', 'default',
    ];

    protected $casts = [
        "items"=> "array"
    ];

}
