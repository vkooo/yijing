<?php
namespace Modules\Article\Services\Admin;


use App\Services\BaseService;
use FormBuilder\Factory\Elm;
use Modules\Article\Models\ArticleCategory;
use Modules\Article\Models\ArticleTags;

class ArticleTagsService extends BaseService
{
    public function __construct(ArticleTags $articleTags)
    {
        $this->model = $articleTags;
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('articleTagsUpdate', ['id' => $id])
            : safe_route('articleTagsCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑标签' : '新增标签');
        $form->setMethod($method);

        $rules = [
            Elm::input("name", "标签名称", $data->name)->required("请填写标签名称")->placeholder('请填写标签名称'),
            Elm::number("sort", "排序", $data->level)->required("请填写排序")->placeholder('请填写排序'),
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }

}
