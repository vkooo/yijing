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

use App\Exceptions\Exception;
use App\Models\Finance\ChargeRecord;
use App\Services\BaseService;

class ChargeRecordService extends BaseService
{
    public function __construct(ChargeRecord $model)
    {
        $this->model = $model;
    }

    protected function buildQuery(array $where = [], array $field = ["member.nickname", "member.id", "charge_record.*"], string $order = 'charge_record.id')
    {
        return $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where) {
                // 按照名称进行搜索
                if (!empty($where['keyword'])) {
                    $keyword = '%' . trim($where['keyword']) . '%';
                    $query->where('member.nickname', 'LIKE', $keyword)
                        ->orwhere(function($query) use($keyword){
                            $query->where('member.realname', 'LIKE', $keyword);
                        })->orwhere(function($query) use($keyword){
                            $query->where('member.mobile', 'LIKE', $keyword);
                        })->orwhere(function($query) use($keyword){
                            $query->where('member.account', 'LIKE', $keyword);
                        })->orwhere(function($query) use($keyword){
                            $query->where('member.email', 'LIKE', $keyword);
                        });
                }
                // 按状态过滤
                if (!empty($where['status'])) {
                    $query->where('charge_record.status', $where['status']);
                }
                if (!empty($where['member_id'])) {
                    $query->where('charge_record.member_id', $where['member_id']);
                }
                // 按日期范围过滤
                if (!empty($where['date'])) {
                    $query->whereBetween('charge_record.created_at', $where['date']);
                }
            })->leftJoin('member', 'member.id', 'charge_record.member_id');
    }

}
