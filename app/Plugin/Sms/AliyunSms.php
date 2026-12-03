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

use AlibabaCloud\Credentials\Credential\Config;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Dysmsapi;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\SendSmsRequest;
use AlibabaCloud\Tea\Exception\TeaError;
use AlibabaCloud\Tea\Utils\Utils\RuntimeOptions;
use App\Exceptions\SmsException;

// Endpoint 请参考 https://api.aliyun.com/product/Dysmsapi

class AliyunSms extends AbstractSms
{

    private $config;

    protected function getDefaultCredentials(): array
    {
        return [
            'secretID' => config('sms.aliyun.access_key_id') ?: config('vkservice.alibaba.access_key_id'),
            'secretKey' => config('sms.aliyun.access_key_secret') ?: config('vkservice.alibaba.secret_key'),
        ];
    }

    protected function initialize(): void
    {
        $this->config = new Config([
            "accessKeyId" => $this->secretID,
            "accessKeySecret" => $this->secretKey,
            "endpoint"=> "dysmsapi.aliyuncs.com",
        ]);
    }

    /**
     * 发送验证码
     * app("AlibabaCloud")->sendSms($params);
     * @throws SmsException
     */
    public function sendSms($params): string
    {
        $client = new Dysmsapi($this->config);

        $config = config("sms.aliyun");
        try {
            $mobile = implode(',', $this->normalizeMobiles($params['mobile']));
            $templateConfig = $this->getTemplate($config['template'] ?? [], $params['template']);
            $this->validateTemplateParam($templateConfig, $params["param"] ?? []);

            $reqArr = array(
                "phoneNumbers" => strval($mobile),
                "signName" => $config["sign"],
                "templateCode" => $templateConfig["code"],
            );
            if (isset($params["param"])){
                $reqArr["templateParam"] = json_encode($params["param"]);
            }
            $sendSmsRequest = new SendSmsRequest($reqArr);
            $runtime = new RuntimeOptions([]);
            $resp = $client->sendSmsWithOptions($sendSmsRequest, $runtime);
            if ($resp->body->code != "OK"){
                throw new SmsException($resp->body->message);
            }
            return "success";
        }catch(\Exception $error) {
            if (!($error instanceof TeaError)) {
                throw new SmsException($error->getMessage());
            }
            // 如有需要，请打印 error
            throw new SmsException($error->getMessage());
        }
    }

}
