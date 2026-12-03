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
use App\Models\Member\ScoreLog;
use App\Services\BaseService;
use Carbon\Carbon;
use Illuminate\Support\Collection;


class ScoreLogService extends BaseService
{
    public function __construct(ScoreLog $model)
    {
        $this->model = $model;
    }

    protected function buildQuery(array $where = [], array $field = ["member.id", "member.mobile", "member.avatar", "member.nickname", "member.realname", 'member_score_log.*'], string $order = "member_score_log.id")
    {

        return $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where){
                if (!empty($where['date'])){
                    $startDate = Carbon::parse($where["date"][0])->startOfDay();
                    $endDate = Carbon::parse($where["date"][1])->endOfDay();
                    $query->whereBetween('member_score_log.created_at', [$startDate, $endDate]);
                }
                if (!empty($where['keyword'])){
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
                // 按日期范围过滤
                if (!empty($where['date'])) {
                    $query->whereBetween('member_score_log.created_at', $where['date']);
                }
                if (!empty($where['status'])) {
                    $query->where('member_score_log.status', $where['status']);
                }
                if (!empty($where['reward_type'])) {
                    $query->where('member_score_log.reward_type', $where['reward_type']);
                }
                if (!empty($where['type'])) {
                    $query->where('member_score_log.type', $where['type']);
                }
                if (!empty($where['action'])) {
                    $query->where('member_score_log.action', $where['action']);
                }
                if (!empty($where['member_id'])) {
                    $query->where('member_score_log.member_id', $where['member_id']);
                }
            })->leftJoin("member", "member.id", "=", "member_score_log.member_id")
            ->orderByDesc($order);
    }

    /**
     * 获取列表
     * @param array $where
     * @return array
     */
    public function lists(array $where = array()): array
    {
        $result = parent::lists($where);
        $result["actions"] = $this->model->actions();
        return $result;
    }
}
