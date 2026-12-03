<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

abstract class BaseService
{
    protected $model;

    protected $query;

    protected function buildQuery(array $where = [], array $field = ['*'], string $order = 'id')
    {
        $query = $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where) {
                // 按照名称进行搜索
                if (!empty($where['keyword'])) {
                    $query->where('name', 'LIKE', '%' . trim($where['keyword']) . '%');
                }
                // 按状态过滤
                if (is_numeric($where['status'])) {
                    $query->where('status', $where['status']);
                }
                // 按日期范围过滤
                if (!empty($where['date'])) {
                    $startDate = Carbon::parse($where["date"][0])->startOfDay();
                    $endDate = Carbon::parse($where["date"][1])->endOfDay();
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }
            });

        if (in_array("sort", $this->model->getFillable())){
            $query->orderByDesc("sort");
        }
        return $query->orderByDesc($order);
    }

    /**
     * 获取列表
     * @param array $where
     * @return array|Collection
     */
    public function lists(array $where = array()): array
    {
        $query = $this->buildQuery($where);

        $total = $query->count();

        $result = pageOffset($query);

        $list = $result->get();

        return array("total"=> $total, "list"=> $list);
    }

    /**
     * 获取所有列表
     * @param array $where
     * @return Collection
     */
    public function selectList(array $where = array()): Collection
    {
        return $this->buildQuery($where)
            ->get();
    }

    /**
     * 添加操作
     * @param array $params
     * @return mixed
     */
    public function create(array $params)
    {
        return $this->model->vkCreate($params);
    }


    public function findById($id = null, array $field = array("*"))
    {
        if ($id){
            $data = $this->model->newQuery()->select($field)->find($id);
            if ($data){
                return $data;
            }
        }
        return null;
    }

    /**
     * 获取某一条数据
     * @param array $where
     * @param array $field 查询的数据
     * @return null | Model
     */
    public function getOne(array $where = array(), array $field = array("*")): ?Model
    {
        $data = $this->model->newQuery()->where($where)->select($field)->orderBy('id', 'desc')->first();
        if ($data){
            return $data;
        }
        return null;
    }

    /**
     * 获取数据是否存在
     * @param array $where
     * @return bool
     */
    public function exists(array $where = array()): bool
    {
        return $this->model->newQuery()->where($where)->exists();
    }

    /**
     * 更新数据
     * @param  array  $params
     * @return mixed
     */
    public function update(array $params)
    {
        return $this->model->vkUpdate($params);
    }

    public function status($id, $status)
    {
        return $this->model->vkStatus($id, $status);
    }

    public function delete($ids)
    {
        return $this->model->vkDelete($ids);
    }

    public function getModel()
    {
        return $this->model->newQuery();
    }
}
