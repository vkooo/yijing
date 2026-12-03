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

use Yansongda\Pay\Pay;

class AliPayStrategy extends AbstractPaymentStrategy{

    /**
     * 初始化支付宝支付应用实例
     * @param array $config 配置参数
     */
    protected function initApp(array $config): void
    {
        $config['app_secret_cert'] = $config['app_secret_cert'] ?? $config['private_key'] ?? '';
        $config['alipay_public_cert_path'] = $config['alipay_public_cert_path'] ?? $config['ali_public_key'] ?? '';
        $config['app_public_cert_path'] = $config['app_public_cert_path'] ?? $config['app_cert_public_key'] ?? '';
        $config['alipay_root_cert_path'] = $config['alipay_root_cert_path'] ?? $config['alipay_root_cert'] ?? '';
        $config['sign_mode'] = $config['sign_mode'] ?? (empty($config['app_public_cert_path']) ? 'PUBLIC_KEY' : 'CERT');
        if ($config['sign_mode'] === 'PUBLIC_KEY' && !empty($config['alipay_public_cert_path'])) {
            $publicKey = \Yansongda\Pay\get_public_cert($config['alipay_public_cert_path']);
            if (!str_contains($publicKey, '-----BEGIN')) {
                $config['alipay_public_cert_path'] = "-----BEGIN PUBLIC KEY-----\n"
                    . chunk_split(preg_replace('/\s+/', '', $publicKey), 64, "\n")
                    . "-----END PUBLIC KEY-----";
            }
        }
        $this->configure('alipay', $config);
        Pay::set(\Yansongda\Pay\Plugin\Alipay\V2\StartPlugin::class, new AlipayStartPlugin());
        $this->app = Pay::alipay();
    }

    /**
     * 获取支付调用方法
     * @param string $env 支付环境
     * @return string
     */
    protected function getPaymentMethod(string $env): string
    {
        $envMap = [
            'web'          => 'web',       // 电脑网站支付
            'h5'           => 'h5',
            'ali_mini'     => 'mini',      // 小程序支付
            'android'      => 'app',       // APP 支付
            'ios'          => 'app',       // APP 支付
            'scan'         => 'scan',      // 扫码支付
        ];

        return $envMap[$env] ?? 'h5';
    }

    /**
     * 准备支付宝支付参数
     * @param array $orderData
     * @param string $method
     * @return array
     */
    protected function prepareParams(array $orderData, string $method): array
    {
        $baseParams = [
            'out_trade_no' => $orderData['order_sn'],
            'subject' => $orderData['name'],
            'total_amount' => $orderData['price'],
        ];
        if (isset($orderData["notify_url"])) {
            $baseParams['_notify_url'] = $orderData['notify_url'];
        }
        if ($method === 'mini') {
            $baseParams['buyer_id'] = $orderData['openid'] ?? '';
        }
//        if (in_array($method, ["mini"])) {
//            $baseParams['openid'] = $orderData['openid'] ?? '';
//        }
        return $baseParams;
    }

    /**
     * 获取支付宝应用实例
     */
    public function getApp(): \Yansongda\Pay\Provider\Alipay
    {
        return $this->app;
    }
}
