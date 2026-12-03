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

use App\Exceptions\Exception;
use App\Models\Auth\User;
use App\Models\Common\Area;
use App\Models\Common\City;
use App\Models\Common\Province;
use App\Models\Member\Member;
use App\Services\BaseService;
use Illuminate\Support\Carbon;

class SystemCommonService extends BaseService
{
    private $province;
    private $city;
    private $area;
    public function __construct(Province $province, City $city, Area $area)
    {
        $this->province = $province;
        $this->city = $city;
        $this->area = $area;
    }

    public function getAddress()
    {
//        ini_set('memory_limit', '-1');
//        $data = $this->province->with(["children"=> function ($query) {
//            $query->with(["children"=>function($query){
//                $query->with("children");
//            }]);
//        }])->get();
//        $jsonData = $data->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
//        $filePath = storage_path('app/public/area.json');
//
//        return $data;
    }

    public function dashboardInit()
    {
        $member_count = Member::count();
        $member_today_count = Member::whereDate('created_at', Carbon::today())->count();
        $user_count = User::count();

        $stats = array(
            array(
                "label"=> "用户总数",
                "value"=> $member_count,
            ),
            array(
                "label"=> "今日注册",
                "value"=> $member_today_count,
            ),
            array(
                "label"=> "总管理员数",
                "value"=> $user_count,
            ),
        );
        return array(
            "stats"=> $stats,
        );
    }

    /**
     * @throws \Exception
     */
    public function memberEchart($params)
    {
        $range = $params["range"];
        if ($range == 1){
            $lastDays = array_reverse(get_previous_dates(date('Y-m-d'), 7));
        }elseif ($range == 2){
            $lastDays = array_reverse(get_previous_dates(date('Y-m-d'), 30));
        }else{
            $today = Carbon::today();
            $startOfMonth = $today->copy()->startOfMonth();
            $dates = collect();

            while ($startOfMonth->lt($today)) {
                $dates->push($startOfMonth->toDateString());
                $startOfMonth->addDay();
            }
            $dates->push($today->toDateString());
            $lastDays = $dates->toArray();
        }

        $member_echarts = array(
            "xAxis"=> $lastDays,
            "count"=> [],
        );
        foreach ($lastDays as $date){
            $count = (new Member)
                ->whereDate('created_at', $date)
                ->count();
            $member_echarts["count"][] = $count;
        }

        return $member_echarts;
    }


}
