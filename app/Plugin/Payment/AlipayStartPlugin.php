<?php

namespace App\Plugin\Payment;

use Yansongda\Pay\Plugin\Alipay\V2\StartPlugin;

use function Yansongda\Pay\get_provider_config;

class AlipayStartPlugin extends StartPlugin
{
    protected function getPayload(array $params): array
    {
        $payload = parent::getPayload($params);
        if ((get_provider_config('alipay', $params)['sign_mode'] ?? '') === 'PUBLIC_KEY') {
            unset($payload['app_cert_sn'], $payload['alipay_root_cert_sn']);
        }

        return $payload;
    }

    protected function getAppCertSn(string $tenant, array $config): string
    {
        if (($config['sign_mode'] ?? '') === 'PUBLIC_KEY') {
            return '';
        }

        return parent::getAppCertSn($tenant, $config);
    }

    protected function getAlipayRootCertSn(string $tenant, array $config): string
    {
        if (($config['sign_mode'] ?? '') === 'PUBLIC_KEY') {
            return '';
        }

        return parent::getAlipayRootCertSn($tenant, $config);
    }
}
