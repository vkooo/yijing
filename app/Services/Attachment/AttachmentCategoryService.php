<?php
/*
 * // +----------------------------------------------------------------------
 * // | SgAdmin快速开发前后端分离管理后台（PHP版）
 * // +----------------------------------------------------------------------
 * // | 欢迎阅读学习系统程序代码，建议反馈是我们前进的动力
 * // | 未经许可不能去掉SgAdmin相关版权
 * // | github：https://github.com/vkooo
 * // | 访问官网：https://www.vk7.cc
 * // | SgAdmin团队 版权所有 拥有最终解释权
 * // +----------------------------------------------------------------------
 * // | Author: SgAdmin Team <author: 1013143203@qq.com>
 * // +----------------------------------------------------------------------
 */

namespace App\Services\Attachment;

use App\Models\Attachment\Category;
use App\Services\BaseService;
use Closure;
use FormBuilder\Factory\Elm;
use Illuminate\Support\Collection;

class AttachmentCategoryService extends BaseService
{
    public function __construct(Category $category)
    {
        $this->model = $category;
    }

    protected function buildQuery(array $where = [], array $field = ["*"], string $order = 'id')
    {
        return $this->model
            ->newQuery()
            ->where(function($query) use ($where){
                // 按照名称进行搜索
                if (!empty($where['keyword'])){
                    $keyword = '%' . trim($where['keyword']) . '%';
                    $query->where('name', 'LIKE', $keyword);
                }
                if (!empty($where['date'])){
                    $query->whereBetween('created_at', $where['date']);
                }
            })->orderByDesc($order);
    }

    public function lists(array $where = [], array $field = []): array
    {
        $list = parent::selectList()->toArray();
        $list = get_trees($list);
        array_unshift($list, [
            "id"=> 0,
            "name"=> "全部图片",
            "children"=> array()
        ]);
        return $list;
    }

    public function selectList(array $where = []): Collection
    {
        return collect(get_trees(parent::selectList($where)->toArray()));
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('attachmentCategoryUpdate', ['id' => $id])
            : safe_route('attachmentCategoryCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑分类' : '新增分类');
        $form->setMethod($method);

        $category = $this->getCategoryOptions(function($query) use ($isEdit, $data) {
            if ($isEdit){
                $query->where('id', '<>', $data->id);
            }
        });

        $options = get_trees($category, "value");
        $rules = [
            Elm::cascader("pid", "上级分类", $isEdit? Category::find($data->id)->getAncestorIds(): [])
                ->placeholder('请选择上级分类')->options($options),
            Elm::input("name", "分类名称", $data->name)->required("请填写分类名称")->placeholder('请填写分类名称'),
            Elm::input("sort", "排序", (int) $data->sort ?? 0)->placeholder('请填写排序'),
        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }

    /**
     * 获取分类下拉选项
     *
     * @param Closure|null $queryCallback
     * @return array
     */
    public function getCategoryOptions(Closure $queryCallback = null): array
    {
        return  $this->model->getCategoryOptions($queryCallback);
    }

    public function create(array $params)
    {
        $params["pid"] = end($params["pid"]) ?? 0;
        parent::create($params);
    }

    public function update(array $params)
    {
        $params["pid"] = end($params["pid"]) ?? 0;
        parent::update($params);
    }
}
