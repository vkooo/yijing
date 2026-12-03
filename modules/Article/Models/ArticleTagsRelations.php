<?php

namespace Modules\Article\Models;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArticleTagsRelations extends BaseModel
{

    protected $table         = 'article_tags_relations';		                // 为模型指定表名
    protected $primaryKey    = 'id';


    protected $fillable = [
        'article_id', 'tag_id', 'create_id'
    ];

    public function saveRole($articleId, $tag_ids){
        self::where('article_id', $articleId)->delete();
        $arr = [];
        foreach ($tag_ids as $tag_id){
            $arr[] = ['article_id'=> $articleId, 'tag_id'=> $tag_id];
        }
        self::insert($arr);
    }
}
