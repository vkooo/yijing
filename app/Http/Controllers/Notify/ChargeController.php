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

namespace App\Http\Controllers\Notify;

use App\Services\Finance\FinanceService;

class ChargeController extends NotifyController
{

    /**
     * 处理微信支付回调
     */
    protected function handleWechatPayment()
    {
        $verifyResult = parent::handleWechatPayment();
        // 微信支付业务处理逻辑
        if ($verifyResult) {
            app(FinanceService::class)->completed($verifyResult["out_trade_no"], $verifyResult, $this->channel->id);
            return $this->app->success();
        }
        return "fail";
    }

    /**
     * 处理支付宝回调
     */
    protected function handleAlipayPayment()
    {
        $verifyResult = parent::handleAlipayPayment();
        // 支付宝业务处理逻辑
        if ($verifyResult) {
            app(FinanceService::class)->completed($verifyResult["out_trade_no"], $verifyResult, $this->channel->id);
            return $this->app->success();
        }
        return "fail";
    }


}
