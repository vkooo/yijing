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
use App\Exceptions\GlobalException;

use function Yansongda\Pay\get_provider_config;

class WechatPayStrategy extends AbstractPaymentStrategy{

    /**
     * 微信支付
     * @return void
     */
    protected function initApp(array $config)
    {
        if (in_array($config['mode'] ?? '', ['dev', 'sandbox', Pay::MODE_SANDBOX, '1'], true)) {
            throw new GlobalException('微信 API v3 请使用正式模式或服务商模式');
        }
        $isLegacy = !array_key_exists('mp_app_id', $config);
        $appId = $isLegacy ? ($config['appid'] ?? '') : ($config['app_id'] ?? '');
        $officialAppId = $config['mp_app_id'] ?? ($isLegacy ? ($config['app_id'] ?? '') : '');
        $config['mp_app_id'] = $officialAppId ?: config('pay.wechat.app_id', '');
        $config['mini_app_id'] = ($config['mini_app_id'] ?? $config['miniapp_id'] ?? '') ?: config('pay.wechat.miniapp_id', '');
        $config['app_id'] = $appId ?: config('pay.wechat.appid', '');
        $config['mch_secret_key'] = ($config['mch_secret_key'] ?? '') ?: config('pay.wechat.mch_secret_key', '');
        $config['mch_secret_cert'] = $config['mch_secret_cert'] ?? $config['cert_key'] ?? '';
        $config['mch_public_cert_path'] = $config['mch_public_cert_path'] ?? $config['cert_client'] ?? '';
        if (!empty($config['wechat_public_key_id']) && !empty($config['wechat_public_key_path'])) {
            $config['wechat_public_cert_path'][$config['wechat_public_key_id']] = $config['wechat_public_key_path'];
        }
        $this->configure('wechat', $config);
        $this->app = Pay::wechat();
    }


    /**
     * 获取支付调用方法
     * @param string $env 支付环境
     * @return string
     */
    protected function getPaymentMethod(string $env): string
    {
        $methods = [
            'wx_mini'       => 'mini',
            'wx_official'   => 'mp',        // 公众号支付
            'h5'            => 'h5',
            'android'       => 'app',       // APP 支付
            'ios'           => 'app',       // APP 支付
            'scan'          => 'scan',      // 扫码支付
        ];
        return $methods[$env] ?? 'h5';
    }

    /**
     * 准备微信支付参数
     * @param array $orderData
     * @param string $method
     * @return array
     */
    protected function prepareParams(array $orderData, string $method): array
    {
        $baseParams = [
            'out_trade_no' => $orderData['order_sn'],
            'description' => $orderData['name'],
            'amount' => [
                'total' => (int) round((float) $orderData['price'] * 100),
                'currency' => 'CNY',
            ],
        ];
        if (in_array($method, ['mini', 'mp'], true)) {
            if (empty($orderData['openid'])) {
                throw new GlobalException('请先绑定当前支付应用的微信账号');
            }
            $config = get_provider_config('wechat', ['_config' => $this->configKey]);
            $payerKey = ($config['mode'] ?? Pay::MODE_NORMAL) === Pay::MODE_SERVICE
                ? 'sub_openid' : 'openid';
            $baseParams['payer'] = [$payerKey => $orderData['openid']];
        }
        if ($method === 'h5') {
            $baseParams['scene_info'] = [
                'payer_client_ip' => request()->ip(),
                'h5_info' => ['type' => 'Wap'],
            ];
        }

        if (isset($orderData["notify_url"])) {
            $baseParams["notify_url"] = $orderData["notify_url"];
        }
        return $baseParams;
    }

    /**
     * 获取支付宝应用实例
     */
    public function getApp(): \Yansongda\Pay\Provider\Wechat
    {
        return $this->app;
    }
}
