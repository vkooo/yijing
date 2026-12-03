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

use InvalidArgumentException;

class PaymentFactory
{


    /**
     * 创建支付策略实例的工厂方法
     *
     * 根据支付提供商类型创建对应的支付策略实现类
     *
     * @param string $provider 支付提供商标识，支持以下值：
     *     - 'wxpay': 微信支付
     *     - 'alipay': 支付宝支付
     *
     * @return PaymentStrategy 支付策略接口实现类的实例
     *
     * @throws InvalidArgumentException 当传入不支持的支付提供商时抛出
     *
     * @example
     * // 使用示例
     * $strategy = PaymentFactory::create('wx');  // 创建微信支付策略
     * $strategy = PaymentFactory::create('alipay');  // 创建支付宝支付策略
     *
     * @see PaymentStrategy 支付策略接口
     * @see WechatPayStrategy 微信支付实现类
     * @see AliPayStrategy 支付宝支付实现类
     */
    public static function create(string $provider, array $config = null): PaymentStrategy
    {
        switch ($provider) {
            case 'wxpay':
                // 返回微信支付策略实例
                return new WechatPayStrategy($config);
            case 'alipay':
                // 返回支付宝支付策略实例
                return new AliPayStrategy($config);
            default:
                // 抛出无效参数异常，提示不支持的支付提供商
                throw new InvalidArgumentException("不支持的支付提供商: {$provider}");
        }
    }

}
