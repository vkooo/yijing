<?php

namespace Modules\Kefu\Models;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class KefuLexicon extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'kefu_lexicon';		                // 为模型指定表名
    protected $primaryKey    = 'id';

    protected $fillable = [
        "category_id", 'name', "content" ,'status', "sort", "create_id"
    ];

    protected $appends = [
        "status_text",
    ];

}
