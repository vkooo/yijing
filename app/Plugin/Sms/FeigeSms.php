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

namespace App\Plugin\Sms;

use App\Exceptions\GlobalException;
use App\Exceptions\SmsException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class FeigeSms extends AbstractSms
{

    const APIURL = 'https://api.4321.sh/sms/template';

    private $config;

    protected function getDefaultCredentials(): array
    {
        $config = config('sms.feige');

        return [
            'secretID' => $config['apikey'] ?? null,
            'secretKey' => $config['secret'] ?? null,
        ];
    }

    protected function initialize(): void
    {
        $this->config = config('sms.feige');
    }

    /**
     * 发送验证码
     * app("TencentCloud")->sendSms($params);
     * @throws GlobalException
     * @throws SmsException
     */
    public function sendSms($params): string
    {
        $config = $this->config;
        $apikey = $this->secretID;
        $secretKey =  $this->secretKey;
//        var_dump($apikey);die;
        if (!$apikey || !$secretKey)
            throw new SmsException("请配置短信");

        try {
            $templateConfig = $this->getTemplate($config['template'] ?? [], $params['template']);
            $templateParam = $this->getTemplateParamSet($templateConfig, $params['param'] ?? []);
            $postData = array (
                'apikey'  =>  $apikey,
                'secret' => $secretKey,
                'content' => implode('||', $templateParam),
                'mobile' => $params["mobile"],
                'sign_id' => $config["sign"],
                'template_id' => $templateConfig['code'],
            );

            $response = (new Client())->post(self::APIURL, [
                'headers' => [
                    "Content-Type"=> "application/json; charset=utf-8"
                ],
                "json"=> $postData
            ]);
            if ($response->getStatusCode() == 200){
                $content = $response->getBody()->getContents();

                $res = json_decode($content, true);
                if ($res["code"] != 0){
                    throw new SmsException($res["msg"]);
                }
            }

            return "success";
        }catch(GuzzleException $e) {
            throw new SmsException($e->getMessage());
        }
    }
}
