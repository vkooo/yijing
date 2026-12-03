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

namespace App\Services\Finance;

use App\Events\MemberMoneyUpdated;
use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Models\Finance\WithdrawRecord;
use App\Services\BaseService;

class WithdrawRecordService extends BaseService
{
    public function __construct(WithdrawRecord $model)
    {
        $this->model = $model;
    }

    protected function buildQuery(array $where = [], array $field = ["member.nickname", "member.id", "withdraw_record.*"], string $order = 'withdraw_record.id')
    {
        return $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where) {
                // 按照名称进行搜索
                if (!empty($where['keyword'])) {
                    $query->where('member.name', 'LIKE', '%' . trim($where['keyword']) . '%');
                }
                // 按日期范围过滤
                if (!empty($where['date'])) {
                    $query->whereBetween('withdraw_record.created_at', $where['date']);
                }
                if (!empty($where['status'])) {
                    $query->where('withdraw_record.status', $where['status']);
                }
                if (!empty($where['method'])) {
                    $query->where('withdraw_record.method', $where['method']);
                }
                if (!empty($where['member_id'])) {
                    $query->where('withdraw_record.member_id', $where['member_id']);
                }
            })->leftJoin('member', 'member.id', 'withdraw_record.member_id')->orderByDesc($order);
    }


    public function findById($id = null, array $field = array("*"))
    {
        if ($id){
            $data = $this->model->with("member")->find($id);
            if ($data){
                return $data;
            }
        }
        return null;
    }

    public function update(array $params)
    {
        $arr["handle_at"] = now();
        $arr["status"] = $params["status"];
        $arr["remark"] = $params["remark"];
        $arr["id"] = $params["id"];

        $record = $this->findById($params["id"]);
        if ($record["status"] != 1){
            throw new GlobalException("操作失败，当前状态:" . $record["status_text"]);
        }
        if ($arr["status"] == 3){
            $memberParams = [
                "memberId"=> $record["member_id"],
                "money"=> abs($record["real_amount"]),
                "memo"=> "用户提现驳回",
                "type"=> 1,
            ];
            event(new MemberMoneyUpdated($memberParams));
        }

        return parent::update($arr);
    }
}
