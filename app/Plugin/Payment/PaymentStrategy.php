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

namespace App\Plugin\Payment;

interface PaymentStrategy
{
    /**
     * 处理支付请求
     *
     * @param array $orderData 订单数据，包含以下字段：
     *    - order_sn: string 订单编号（必填）
     *    - name: string 订单标题（必填）
     *    - price: float 支付金额（单位：元，必填）
     *    - extra: array 支付渠道额外参数（可选）
     *
     * @param string $env 支付环境类型，支持以下值：
     *    - wx_mini: 微信小程序支付
     *    - wx_official: 微信公众号支付
     *    - h5: 移动端H5支付
     *    - web: PC网页支付
     *    - ali_mini: 支付宝小程序支付
     *    - android: 安卓APP支付
     *    - ios: iOS APP支付
     *    - scan: 扫码支付
     *
     * @return mixed 返回统一格式的支付数据
     */
    public function pay(array $orderData, string $env);

    public function callback(array $contents): array;

    public function getApp(): \Yansongda\Pay\Contract\ProviderInterface;
}
