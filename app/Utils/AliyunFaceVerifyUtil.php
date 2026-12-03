<?php

namespace App\Utils;

use App\Exceptions\GlobalException;
use GuzzleHttp\Client;

class AliyunFaceVerifyUtil
{
    protected $client;
    protected $accessKeyId;
    protected $secretKey;
    protected $config;

    public function __construct()
    {
        $this->accessKeyId = trim((string) vk_config('member_config_auth_face_access_key_id'));
        $this->secretKey = trim((string) vk_config('member_config_auth_face_secret_key'));
        $this->config = [
            'endpoint' => vk_config('member_config_auth_face_endpoint') ?: 'cloudauth.cn-shanghai.aliyuncs.com',
            'timeout' => (int) (vk_config('member_config_auth_face_timeout') ?: 10),
            'scene_id' => vk_config('member_config_auth_face_scene_id'),
            'product_code' => 'ID_PRO',
            'model' => 'LIVENESS',
            'cert_type' => 'IDENTIFY_CARD',
        ];
        $this->client = new Client([
            'timeout' => (float) ($this->config['timeout'] ?? 10),
        ]);
    }

    public function initFaceVerify(array $params): array
    {
        $this->ensureConfigured();

        $apiParams = [
            'Action' => 'InitFaceVerify',
            'CertName' => $params['realname'],
            'CertNo' => $params['idcard'],
            'MetaInfo' => $params['meta_info'] ?? '{}',
            'ProductCode' => $this->config['product_code'] ?? 'ID_PRO',
            'Model' => $this->config['model'] ?? 'LIVENESS',
            'CertType' => $this->config['cert_type'] ?? 'IDENTIFY_CARD',
            'OuterOrderNo' => $params['outer_order_no'],
            'SceneId' => $this->config['scene_id'],
        ];
        if (!empty($params['return_url'])) {
            $apiParams['ReturnUrl'] = $params['return_url'];
        }

        return $this->request($apiParams);
    }

    public function describeFaceVerify(string $certifyId): array
    {
        $this->ensureConfigured();

        $apiParams = [
            'Action' => 'DescribeFaceVerify',
            'CertifyId' => $certifyId,
            'SceneId' => $this->config['scene_id'],
        ];

        $body = $this->request($apiParams);
        return $this->normalizeDescribeResult($body);
    }

    protected function request(array $apiParams): array
    {
        $endpoint = $this->config['endpoint'] ?? 'cloudauth.cn-shanghai.aliyuncs.com';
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

        try {
            $response = $this->client->request($method, 'https://' . $endpoint . '/', [
                'form_params' => $params,
            ]);
            $body = json_decode((string) $response->getBody(), true);
        } catch (\Exception $e) {
            throw new GlobalException('阿里云人脸认证请求失败：' . $e->getMessage());
        }

        if (!is_array($body)) {
            throw new GlobalException('阿里云人脸认证返回异常');
        }
        if (!empty($body['Code']) && !in_array((string) $body['Code'], ['OK', '200'], true)) {
            throw new GlobalException($body['Message'] ?? '阿里云人脸认证失败');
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
        if (!$this->accessKeyId || !$this->secretKey || empty($this->config['scene_id'])) {
            throw new GlobalException('请先配置阿里云 AccessKey 和实人认证 SceneId');
        }
    }

    protected function normalizeDescribeResult(array $body): array
    {
        $result = $body['ResultObject'] ?? [];
        $passedValue = $result['Passed'] ?? $result['passed'] ?? false;
        $passed = $passedValue === true || in_array((string) $passedValue, ['T', 'true', '1', 'Y'], true);
        $subCode = (string) ($result['SubCode'] ?? $result['subCode'] ?? '');
        if (!$passed && in_array($subCode, ['200', '2000'], true)) {
            $passed = true;
        }

        $materialInfo = $result['MaterialInfo'] ?? $result['Message'] ?? '';
        if (is_array($materialInfo)) {
            $materialInfo = json_encode($materialInfo, JSON_UNESCAPED_UNICODE);
        }
        $message = (string) $materialInfo;
        if (!$passed && $subCode === '206') {
            $message = '业务策略限制，请检查阿里云认证场景的风控和认证次数配置';
        }
        if (!$message) {
            $message = (string) ($body['Message'] ?? '人脸认证未通过');
        }

        return [
            'passed' => $passed,
            'request_id' => $body['RequestId'] ?? '',
            'code' => $subCode ?: (string) ($body['Code'] ?? ''),
            'message' => $message,
            'raw' => $body,
        ];
    }
}
