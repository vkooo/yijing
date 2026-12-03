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

declare(strict_types=1);

namespace App\Traits;

use App\Exceptions\GlobalException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

trait MysqlTable
{
    public function setFilterFields(array $params): array
    {
        $fields = Schema::getColumnListing($this->getTable());
        foreach ($params as $key => $param) {
            if (!in_array($key, $fields)) unset($params[$key]);
        }
        // 同时过滤时间戳字段【时间戳只允许自动更改，不允许手动设置】
        if ($this->timestamps === true && isset($params[self::CREATED_AT])) unset($params[self::CREATED_AT]);
        if ($this->timestamps === true && isset($params[self::UPDATED_AT])) unset($params[self::UPDATED_AT]);
        return $params;
    }

    /**
     * @throws GlobalException
     * @throws \Exception
     */
    public function vkUpdate(array $params)
    {
        if (request("req_user_id")){
            $params["update_id"] = request("req_user_id");
        }
        DB::beginTransaction();
        try {
            $primaryKey = $this->getKeyName();
            $id = $params[$primaryKey];
            unset($params[$primaryKey]);
            $update = $this->newQuery()->find($id)->update($this->setFilterFields($params));
            DB::commit();
            if ($update){
                return $id;
            }
            return 0;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }
    }

    public function vkStatus($id, $status)
    {
        $params = ["status"=> $status];
        if (request("req_user_id")){
            $params["update_id"] = request("req_user_id");
        }
        DB::beginTransaction();
        try {
            $this->newQuery()->find($id)->update($params);
            DB::commit();
            return $id;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }
    }

    /**
     * @throws GlobalException
     * @throws \Exception
     */
    public function vkCreate(array $params)
    {
        if (request("req_user_id")){
            $params["create_id"] = request("req_user_id");
        }

        DB::beginTransaction();
        try {
            $primaryKey = $this->getKeyName();
            unset($params[$primaryKey]);
            $res = $this->newQuery()->create($this->setFilterFields($params));
            DB::commit();
            return $res;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }
    }

    /**
     * @throws GlobalException
     * @throws \Exception
     */
    public function vkDelete($ids)
    {
        if (!is_array($ids)){
            $ids = explode(",", $ids);
        }
        DB::beginTransaction();
        try {
            $this->newQuery()->whereIn('id', $ids)->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }
    }

    /*
     * 生成唯一码 数字类型
     * @param $length
     * @return string
     */
    protected static function makeUniqueCodeNumber($length = 6): int
    {
        $code = make_random_number($length);
        while (self::where('code', $code)->exists()) {
            $code = make_random_number($length);
        }
        return $code;
    }

    /*
    * 生成唯一码 字符串类型
    * @param $length
    * @return string
    */
    protected static function makeUniqueCodeString($length = 6): string
    {
        $code = make_random_string($length);
        while (self::where('code', $code)->exists()) {
            $code = make_random_string($length);
        }
        return $code;
    }

//    private $whereQ = [];
//    private $selectQ = ['*'];
//    private $withQ = [];
//    private $withCountQ = [];
//    private $sortQ = ['id'=>'desc'];
//    private $pageQ;
//    private $limitQ;
//
//
//    public function whereQ($where){
//        $this->whereQ=$where;
//        return $this;
//    }
//
//    public function selectQ($select){
//        $this->selectQ=$select;
//        return $this;
//    }
//
//    public function withQ($with){
//        $this->withQ=$with;
//        return $this;
//    }
//
//    public function withCountQ($withCount){
//        $this->withCountQ=$withCount;
//        return $this;
//    }
//
//    public function sortQ(array $sort){
//        $this->sortQ=$sort;
//        return $this;
//    }
//
//    public function whereHasQ($whereHas = []){
//        if (!empty($whereHas)) foreach ($whereHas as $key => $val) {
//            $this->whereHas($key, function ($query) use ($val) {
//                $query->where($val);
//            });
//        }
//        return $this;
//    }
//
//    public function whereHasInQ($whereHasIn = []){
//        if (!empty($whereHasIn)) foreach ($whereHasIn as $key => $val) {
//            $this->whereHas($key, function ($query) use ($val) {
//                $query->whereIn($val);
//            });
//        }
//        return $this;
//    }
//
//    public function whereInQ($whereIn = []){
//        if (!empty($whereIn)) foreach ($whereIn as $val) {
//            $this->whereIn($val[0], $val[1]);
//        }
//        return $this;
//    }
//
//    public function orwhereQ($orwhere = []){
//        if (!empty($orwhere)) foreach ($orwhere as $val) {
//            $this->orWhere($val);
//        }
//        return $this;
//    }
//
//    public function paginate($page ,$limit)
//    {
//        $this->pageQ=$page;
//        $this->limitQ=$limit;
//        return $this;
//    }
//
//    public function getAll($count = true)
//    {
//
//        $model = $this->where($this->whereQ)
//            ->with($this->withQ)
//            ->select($this->selectQ);
//
//        if($count) {
//            $total = $model->count();
//        }
//        if ($this->pageQ){
//            $model->offset(($this->pageQ - 1) * $this->limitQ);
//            $model->limit($this->limitQ);
//        }
//
//        $model->when($this->sortQ, function ($query, $sort) {
//            foreach ($sort as $k => $v) {
//                $query->orderBy($k, $v);
//            }
//        });
//
//        $lst = $model->get()->toArray() ?? [];
//        if ($count){
//            return [
//                'total'=>isset($total) ?$total: 0,
//                'lst'=>$lst,
//            ];
//        }
//        return $lst;
//    }
//
//
//    /*
//     * 过滤移除非当前表的字段参数
//     *
//     * @param  array  $params
//     *
//     * @return array
//     */
//    public function setFilterFields(array $params): array
//    {
//        $fields = Schema::getColumnListing($this->getTable());
//        foreach ($params as $key => $param) {
//            if (!in_array($key, $fields)) unset($params[$key]);
//        }
//        // 同时过滤时间戳字段【时间戳只允许自动更改，不允许手动设置】
//        if ($this->timestamps === true && isset($params[self::CREATED_AT])) unset($params[self::CREATED_AT]);
//        if ($this->timestamps === true && isset($params[self::UPDATED_AT])) unset($params[self::UPDATED_AT]);
//        return $params;
//    }
//
//    /*
//     * 更新数据
//     *
//     * @param  array  $params
//     *
//     * @return mixed
//     */
//    public function updateItem(array $params)
//    {
//        $model = $this::query();
//
//        DB::beginTransaction();
//        try {
//            $primaryKey = self::getKeyName();
//            $id = $params[$primaryKey];
//            unset($params[$primaryKey]);
//            $model->find($id)->update(self::setFilterFields($params));
//            DB::commit();
//            return $id;
//        } catch (\Exception $e) {
//            DB::rollBack();
//            throw new GlobalException($e->getMessage());
//        }
//
//    }
//    public function createItem(array $params){
//        $model = $this::query();
//
//        DB::beginTransaction();
//        try {
//            $primaryKey = self::getKeyName();
//            unset($params[$primaryKey]);
//            $res = $model->create(self::setFilterFields($params));
//            DB::commit();
//            return $res->id;
//        } catch (\Exception $e) {
//            DB::rollBack();
//            throw new GlobalException($e->getMessage());
//        }
//    }
//    public function delItem($ids){
//        $model = $this::query();
//        if (!is_array($ids)) {
//            $ids = [$ids];
//        }
//        $model->whereIn('id', $ids)->delete();
////        withTrashed() 显示所有数据
////            onlyTrashed() 显示删除数所
////            restore()还原数据
//    }
}
