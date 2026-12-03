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

namespace App\Services\Member;

use App\Exceptions\Exception;
use App\Models\Member\MemberLogins;
use App\Services\BaseService;
use Carbon\Carbon;
use Illuminate\Support\Collection;


class MemberLoginsService extends BaseService
{
    public function __construct(MemberLogins $logins)
    {
        $this->model = $logins;
    }

    protected function buildQuery(array $where = [], array $field = ["member.id", "member.mobile", 'member_logins.*'], string $order = "member_logins.id")
    {

        return $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where){
                if (!empty($where['date'])){
                    $startDate = Carbon::parse($where["date"][0])->startOfDay();
                    $endDate = Carbon::parse($where["date"][1])->endOfDay();
                    $query->whereBetween('member_logins.created_at', [$startDate, $endDate]);
                }
//                if (!empty($where['province_code'])){
//                    $query->where('member_logins.province_code', $where['province_code']);
//                }
//                if (!empty($where['city_code'])){
//                    $query->where('member_logins.city_code', $where['city_code']);
//                }
//                if (!empty($where['area_code'])){
//                    $query->where('member_logins.area_code', $where['area_code']);
//                }
            })->leftJoin("member", "member.id", "=", "member_logins.member_id")
            ->orderByDesc($order);
    }

}
