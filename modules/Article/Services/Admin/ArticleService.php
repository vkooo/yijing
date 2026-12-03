<?php
namespace Modules\Article\Services\Admin;


use App\Services\BaseService;
use Modules\Article\Models\Article;
use Modules\Article\Models\ArticleCategory;
use Modules\Article\Models\ArticleTagsRelations;

class ArticleService extends BaseService
{
    private $relations;

    public function __construct(Article $article, ArticleTagsRelations $relations)
    {
        $this->model = $article;
        $this->relations = $relations;
    }

    protected function buildQuery(array $where = [], array $field = ["article_category.name as article_category_name", "article.*"], string $order = 'article.id')
    {
        return $this->model
            ->select($field)
            ->where(function($query) use ($where){
                // 按照名称进行搜索
                if (!empty($where['keyword'])){
                    $keyword = '%' . trim($where['keyword']) . '%';
                    $query->where('article.title', 'LIKE', $keyword)
                        ->orwhere(function($query) use($keyword){
                            $query->where('article.subtitle', 'LIKE', $keyword);
                        });
                }
                if (!empty($where['date'])){
                    $query->whereBetween('created_at', $where['date']);
                }
                if (!empty($where['status'])){
                    $query->where('article.status', $where['status']);
                }
                if (!empty($where['category_id'])){
                    $query->where('article.category_id', $where['category_id']);
                }
            })
            ->leftJoin("article_category", "article.category_id" , "=", "article_category.id");
    }

    public function findById($id = null, array $field = array("*"))
    {
        $result = array(
            "tags_ids"=> [],
        );
        if ($id){
            $result = parent::findById($id);
            $result["tags_ids"] = $this->relations->where("article_id", $id)->pluck("tag_id")->all();
        }

        return $result;
    }

    public function create(array $params)
    {
        $data = parent::create($params);

        $this->relations->saveRole($data->id, $params["tags_ids"]);
    }

    public function update(array $params)
    {
        parent::update($params);

        $this->relations->saveRole($params["id"], $params["tags_ids"]);
    }
}
