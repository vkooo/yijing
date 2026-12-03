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

namespace App\Http\Controllers\Api;

use App\Services\Finance\ChargeRecordService;
use App\Services\Finance\CommissionLogService;
use App\Services\Finance\FinanceService;
use App\Services\Finance\MoneyLogService;
use App\Services\Finance\ScoreLogService;
use App\Services\Finance\WithdrawRecordService;
use App\Services\Finance\WithdrawRuleService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FinanceController extends ApiController
{

    public function __construct(FinanceService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    public function scoreLog(Request $request){
        $member = request("member");
        $where = array(
            "member_id"=> $member->id,
            "status"=> $request->input("status"),
        );
        return success(app(ScoreLogService::class)->lists($where));
    }

    /**
     * 佣金记录
     * @param Request $request
     * @return JsonResponse
     */
    public function commissionLog(Request $request): JsonResponse
    {
        $member = request("member");
        $where = array(
            "member_id"=> $member->id,
            "type"=> $request->input("type"),
        );
        return success(app(CommissionLogService::class)->lists($where));
    }

    /**
     * 余额记录
     * @param Request $request
     * @return JsonResponse
     */
    public function moneyLog(Request $request): JsonResponse
    {
        $member = request("member");
        $month = $request->input("month");
        $where = array(
            "member_id"=> $member->id,
            "type"=> $request->input("type"),
        );
        if (is_string($month) && preg_match('/^\d{4}-\d{2}$/', $month)) {
            $date = Carbon::createFromFormat('Y-m', $month);
            $where['date'] = [
                $date->copy()->startOfMonth()->toDateString(),
                $date->copy()->endOfMonth()->toDateString(),
            ];
        }
        $service = app(MoneyLogService::class);
        $result = $service->lists($where);
        $result['summary'] = $service->summary($where);
        return success($result);
    }

    public function withdrawInit(Request $request){

        return success($this->service->withdrawInit($request->input()));
    }

    public function withdrawSubmit(Request $request){

        return success($this->service->withdrawSubmit($request->input()));
    }

    public function withdrawLists(Request $request): JsonResponse
    {
        return success(app(WithdrawRecordService::class)->lists([
            'member_id' => request('member')->id,
            'status' => $request->input('status'),
        ]));
    }

    /**
     * 充值记录
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function chargeLists(Request $request){

        $result = app(ChargeRecordService::class)->lists(array(
            "member_id" => request("member")->id,
            "status" => $request->input("status"),
        ));
        return success($result);
    }

    public function chargeInit(Request $request){

        return success($this->service->chargeInit($request->input()));
    }

    public function chargeSubmit(Request $request){

        return success($this->service->chargeSubmit($request->input()));
    }


}
