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

namespace App\Services\System;

use App\Models\Setting\SysConfigCategory;
use App\Models\Setting\SysConfig;
use App\Exceptions\GlobalException;
use App\Services\BaseService;
use Closure;
use FormBuilder\Factory\Elm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Route;

class SystemConfigCategoryService extends BaseService
{

    public function __construct(SysConfigCategory $category)
    {
        $this->model = $category;
    }

    protected function buildQuery(array $where = [], array $field = ['*'], string $order = 'sort')
    {
        return $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where) {
                if (!empty($where['name'])) {
                    $query->where('name', 'LIKE', '%' . trim($where['name']) . '%');
                }
                if (!empty($where['key'])) {
                    $query->where('key', 'LIKE', '%' . trim($where['key']) . '%');
                }
                if (!empty($where['keyword'])) {
                    $keyword = trim($where['keyword']);
                    $query->where(function ($query) use ($keyword) {
                        $query->where('name', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('key', 'LIKE', '%' . $keyword . '%');
                    });
                }
                // 按状态过滤
                if (isset($where['status']) && is_numeric($where['status'])) {
                    $query->where('status', $where['status']);
                }
            })->orderByDesc($order)->orderBy("id", "desc");
    }

    public function delete($ids)
    {
        $ids = is_array($ids) ? $ids : explode(',', (string) $ids);
        $categories = $this->model->newQuery()->whereIn('id', $ids)->get();

        foreach ($categories as $category) {
            if ((int) $category->is_system === 1) {
                throw new GlobalException('系统固定分类不能删除');
            }
            if ($this->model->newQuery()->where('parent_id', $category->id)->exists()) {
                throw new GlobalException('请先删除该分类下的子分类');
            }
            if (SysConfig::query()->where('category_id', $category->id)->exists()) {
                throw new GlobalException('请先删除该分类下的配置');
            }
        }

        return parent::delete($ids);
    }

    /**
     * 获取列表
     * @param array $where
     * @return array|Collection
     */
    public function lists(array $where = array()): array
    {
        $data = parent::selectList($where)->toArray();

        // 搜索结果可能只有子分类，不应因父节点未命中而被树形转换丢弃。
        if (!empty($where['name']) || !empty($where['key']) || !empty($where['keyword'])) {
            return array_values($data);
        }

        $list = get_trees($data, 'id', 'parent_id');

        return $list;
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('systemSysConfigCategoryUpdate', ['id' => $id])
            : safe_route('systemSysConfigCategoryCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑配置分类' : '新增配置分类');
        $form->setMethod($method);

        $rules = [
            Elm::select("parent_id", '上级分类：',  (int) $data->parent_id ?? 0)
                ->options(function () use ($isEdit, $data) {
                    return $this->getCategoryOptions(function($query) use ($isEdit, $data) {
                        $query->where('parent_id', 0);
                        if ($isEdit){
                            $query->where('id', '<>', $data->id);
                        }
                        return $query;
                    });
                })
                ->placeholder('请选择分类'),
            Elm::input("name", "配置名称", $data->name)->required("请填写配置名称")->placeholder('请填写配置名称'),
            Elm::input("key", "配置key", $data->key)->required("请填写配置key")->placeholder('请填写配置key'),
            Elm::input("desc", "配置描述", $data->desc)->type("textarea")->placeholder('请填写配置描述'),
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
     * 获取分类下拉选项
     *
     * @param Closure|null $queryCallback
     * @return array
     */
    public function getCategoryOptions(Closure $queryCallback = null): array
    {
        return  $this->model->getCategoryOptions($queryCallback);
    }

    /**
     * 根据分类组和商家ID生成表单选项
     * 该方法主要用于生成基于不同分类的配置表单。它通过遍历分类列表，并为每个分类生成相应的表单字段。
     *
     * @param int $pid 父分类的ID，用于指定查询的父分类
     * @param string $tab_id
     * @return Collection
     */
    public function getTabs(int $pid, string $tab_id = ''): Collection
    {
        return $this->model
            ->newQuery()
            ->select(["id", "name", "key"])
            ->where('parent_id', $pid)
            ->where('status',1)
            ->orderBy('sort', "desc")
            ->orderBy('id', "desc")
            ->get();
    }
}
