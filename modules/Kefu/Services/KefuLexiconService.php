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

namespace Modules\Kefu\Services;

use App\Services\BaseService;
use FormBuilder\Factory\Elm;
use Illuminate\Support\Collection;
use Modules\Kefu\Models\KefuLexicon;
use Modules\Kefu\Models\KefuLexiconCategory;

class KefuLexiconService extends BaseService
{

    public function __construct(KefuLexicon $model)
    {
        $this->model = $model;
    }

    protected function buildQuery(array $where = [], array $field = ["kefu_lexicon_category.name as category_name", "kefu_lexicon_category.id", "kefu_lexicon.*"], string $order = "kefu_lexicon.id")
    {
        return $this->model
            ->select($field)
            ->where(function($query) use ($where){
                if (!empty($where['date'])){
                    $query->whereBetween('kefu_lexicon.created_at', $where['date']);
                }
                if (!empty($where['category_id'])){
                    $query->where('kefu_lexicon_category.id', $where['category_id']);
                }
            })
            ->leftJoin("kefu_lexicon_category", "kefu_lexicon_category.id", "=", "kefu_lexicon.category_id")
            ->orderByDesc($order);
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('kefuLexiconUpdate', ['id' => $id])
            : safe_route('kefuLexiconCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑客服词库' : '新增客服词库');
        $form->setMethod($method);

        $rules = [
            Elm::select("category_id", '所属分类：',  (int) $data->category_id ?? 0)
                ->options(function () use ($isEdit, $data) {
                    return app(KefuLexiconCategoryService::class)->getCategoryOptions();
                })
                ->placeholder('请选择分类'),
            Elm::input("name", "标题", $data->name)->required("请填写标题")->placeholder('请填写标题'),
            Elm::input("content", "内容", $data->content)
                ->type('textarea')
                ->required("请填写内容")->placeholder('请填写内容'),
            Elm::input("sort", "排序", $data->sort ?? 0)->type("number")->placeholder('请输入排序'),
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }

    /**
     * 获取客服工作台可用的快捷消息。
     */
    public function quickMessages(int $page = 1): array
    {
        $categories = KefuLexiconCategory::query()
            ->where('status', 1)
            ->orderByDesc('sort')
            ->orderByDesc('id')
            ->get(['id', 'name']);

        $categoryIds = $categories->pluck('id')->map(function ($id) {
            return (int) $id;
        })->all();

        $lexiconQuery = $this->model->newQuery()
            ->where('status', 1)
            ->where(function ($query) use ($categoryIds) {
                $query->where('category_id', 0);
                if (!empty($categoryIds)) {
                    $query->orWhereIn('category_id', $categoryIds);
                }
            })
            ->orderByDesc('sort')
            ->orderByDesc('id');

        $pagination = $lexiconQuery->paginate(
            100,
            ['id', 'category_id', 'name', 'content'],
            'page',
            max(1, $page)
        );
        $lexicons = $pagination->getCollection();
        $groups = [];
        foreach ($categories as $category) {
            $groups[(int) $category->id] = [
                'id' => (int) $category->id,
                'name' => (string) $category->name,
                'items' => [],
            ];
        }

        $uncategorized = [];
        foreach ($lexicons as $lexicon) {
            $item = [
                'id' => (int) $lexicon->id,
                'name' => (string) $lexicon->name,
                'content' => (string) $lexicon->content,
            ];
            $categoryId = (int) $lexicon->category_id;
            if ($categoryId > 0 && isset($groups[$categoryId])) {
                $groups[$categoryId]['items'][] = $item;
            } else {
                $uncategorized[] = $item;
            }
        }

        $result = [];
        if (!empty($uncategorized)) {
            $result[] = [
                'id' => 0,
                'name' => '未分类',
                'items' => $uncategorized,
            ];
        }
        foreach ($groups as $group) {
            if (!empty($group['items'])) {
                $result[] = $group;
            }
        }

        return [
            'categories' => $result,
            'pagination' => [
                'current_page' => $pagination->currentPage(),
                'per_page' => $pagination->perPage(),
                'last_page' => $pagination->lastPage(),
                'total' => $pagination->total(),
            ],
        ];
    }

}
