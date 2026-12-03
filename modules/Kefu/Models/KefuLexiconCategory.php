<?php

namespace Modules\Kefu\Models;
use App\Models\BaseModel;
use Closure;
use Illuminate\Database\Eloquent\SoftDeletes;

class KefuLexiconCategory extends BaseModel
{
    use SoftDeletes;

    protected $table         = 'kefu_lexicon_category';		                // 为模型指定表名
    protected $primaryKey    = 'id';

    protected $fillable = [
        'name' ,'status', "sort", "create_id"
    ];

    protected $appends = [
        "status_text",
    ];

    /**
     * 获取分类下拉选项
     *
     * @param Closure|null $queryCallback
     * @return array
     */
    public function getCategoryOptions(Closure $queryCallback = null): array
    {
        $query = self::where('status', 1)
            ->orderBy('sort', 'desc')
            ->select(['id as value', 'name as label']);
        // 应用额外的查询条件
        if ($queryCallback) {
            $query->where($queryCallback);
        }
        return $query->get()
            ->prepend(['value' => 0, 'label' => '顶级分类'])
            ->toArray();
    }
}
