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

namespace App\Services\Member;

use App\Exceptions\GlobalException;
use App\Models\Member\MemberAddress;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;

class MemberAddressService extends BaseService{

    public function __construct(
        MemberAddress $address
    )
    {
        $this->model = $address;
    }

    public function lists(array $where = [], array $field = []): array
    {
        $memberId = request("member")->id;
        $list = $this->selectList(array(
            "member_id" => $memberId
        ));
        return  array("total"=> count($list), "list"=> $list);
    }

    public function create(array $params){


        DB::beginTransaction();
        try {
            $memberId = request("member")->id;
            $params["member_id"] = $memberId;

            if ($params["default"] = 1){
                $this->model->newQuery()->where("member_id", $memberId)->update([
                    "default"=> 0
                ]);
            }

            $this->model->newQuery()->create($params);
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }
    }

    public function findById($id = null, array $field = array("*")){
        $memberId = request("member")->id;
        $data = $this->model->newQuery()->where("member_id", $memberId)->where("id", $id)->first();
        return $data;
    }

    /**
     * @throws GlobalException
     */
    public function update(array $params){
        $memberId = request("member")->id;

        DB::beginTransaction();
        try {
            if ($params["default"] == 1){
                $this->model->newQuery()->where("member_id", $memberId)->update(["default"=> 0]);
            }
            $this->model->newQuery()->find($params["id"])->vkUpdate($params);
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }
    }

    public function setDefault($id){
        $memberId = request("member")->id;
        DB::beginTransaction();
        try {
            $this->model->newQuery()
                ->where('member_id', $memberId)
                ->update([
                    'default' => DB::raw("IF(id = {$id}, 1, 0)")
                ]);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }
    }

}
