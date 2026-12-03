<?php

namespace Modules\Article\Models;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'article';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $appends = [
        "status_text"
    ];

    protected $fillable = [
        'title', "subtitle", 'category_id', 'content', 'image', 'status', 'sort', 'create_id'
    ];
}
