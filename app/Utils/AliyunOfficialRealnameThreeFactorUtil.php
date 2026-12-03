<?php

namespace App\Utils;

use App\Exceptions\GlobalException;
use GuzzleHttp\Client;

class AliyunOfficialRealnameThreeFactorUtil
{
    protected $client;
    protected $accessKeyId;
    protected $secretKey;
    protected $config;

    public function __construct()
    {
        $config = vk_config(
            'realname_three_factor_access_key_id'
            , 'realname_three_factor_secret_key'
            , 'realname_three_factor_enable'
            , 'realname_three_factor_endpoint'
            , 'realname_three_factor_timeout'
        );
        $this->accessKeyId = trim((string) $config['realname_three_factor_access_key_id']);
        $this->secretKey = trim((string) $config['realname_three_factor_secret_key']);
        $this->config = [
            'enabled' => (int) $config['realname_three_factor_enable'],
            'endpoint' => $config['realname_three_factor_endpoint'] ?: 'cloudauth.aliyuncs.com',
            'timeout' => (int) ($config['realname_three_factor_timeout'] ?: 5),
        ];
        $this->client = new Client([
            'timeout' => (float) ($this->config['timeout'] ?? 5),
        ]);
    }

    public function verify(string $realname, string $idcard, string $mobile): array
    {
        $this->ensureConfigured();

        $body = $this->request([
            'Action' => 'Mobile3MetaDetailVerify',
            'ParamType' => 'normal',
            'IdentifyNum' => $idcard,
            'UserName' => $realname,
            'Mobile' => $mobile,
        ]);

        return $this->normalizeResult($body);
    }

    public function isEnabled(): bool
    {
        return (int) ($this->config['enabled'] ?? 1) === 1;
    }

    protected function request(array $apiParams): array
    {
        $method = 'POST';
        $params = array_merge([
            'Format' => 'JSON',
            'Version' => '2019-03-07',
            'AccessKeyId' => $this->accessKeyId,
            'SignatureMethod' => 'HMAC-SHA1',
            'Timestamp' => gmdate('Y-m-d\TH:i:s\Z'),
            'SignatureVersion' => '1.0',
            'SignatureNonce' => str_replace('.', '', uniqid('', true)),
        ], $apiParams);
        $params['Signature'] = $this->sign($method, $params);

        $endpoint = trim($this->config['endpoint'] ?? 'cloudauth.aliyuncs.com');
        $url = preg_match('#^https?://#i', $endpoint)
            ? rtrim($endpoint, '/') . '/'
            : 'https://' . trim($endpoint, '/') . '/';

        try {
            $response = $this->client->request($method, $url, [
                'form_params' => $params,
            ]);
            $body = json_decode((string) $response->getBody(), true);
        } catch (\Exception $e) {
            throw new GlobalException('三要素认证请求失败：' . $e->getMessage());
        }

        if (!is_array($body)) {
            throw new GlobalException('三要素认证返回异常');
        }

        return $body;
    }

    protected function sign(string $method, array $params): string
    {
        ksort($params);
        $canonicalized = [];
        foreach ($params as $key => $value) {
            $canonicalized[] = $this->percentEncode($key) . '=' . $this->percentEncode((string) $value);
        }
        $stringToSign = $method . '&%2F&' . $this->percentEncode(implode('&', $canonicalized));

        return base64_encode(hash_hmac('sha1', $stringToSign, $this->secretKey . '&', true));
    }

    protected function percentEncode(string $value): string
    {
        return str_replace('%7E', '~', rawurlencode($value));
    }

    protected function ensureConfigured(): void
    {
        if (!$this->accessKeyId || !$this->secretKey) {
            throw new GlobalException('请先配置阿里云 AccessKey');
        }
    }

    protected function normalizeResult(array $body): array
    {
        $result = is_array($body['ResultObject'] ?? null) ? $body['ResultObject'] : [];
        $requestCode = (string) ($body['Code'] ?? '');
        $bizCode = (string) ($result['BizCode'] ?? '');
        $subCode = (string) ($result['SubCode'] ?? '');
        $passed = $requestCode === '200' && $bizCode === '1' && $subCode === '101';

        $messages = [
            '101' => '三要素校验一致',
            '201' => '手机号与姓名、证件号均不一致',
            '202' => '手机号与姓名一致，但与证件号不一致',
            '203' => '手机号与姓名不一致，但与证件号一致',
            '204' => '三要素信息不一致',
            '301' => '三要素信息查无记录',
        ];
        $message = $requestCode === '200'
            ? ($messages[$subCode] ?? (string) ($body['Message'] ?? '三要素认证失败'))
            : (string) ($body['Message'] ?? '三要素接口调用失败');

        return [
            'passed' => $passed,
            'provider' => 'aliyun_official',
            'request_id' => (string) ($body['RequestId'] ?? ''),
            'code' => $subCode ?: ($bizCode ?: $requestCode),
            'message' => $message,
            'raw' => $body,
        ];
    }
}
