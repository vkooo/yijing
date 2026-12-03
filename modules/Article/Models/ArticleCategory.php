<?php

namespace Modules\Article\Models;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArticleCategory extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'article_category';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $datas = ['deleted_at'];

    protected $appends = [
        "status_text"
    ];

    protected $fillable = [
        'name', 'status', 'sort', 'create_id'
    ];
}
