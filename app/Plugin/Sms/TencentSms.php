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

use App\Exceptions\SmsException;
use TencentCloud\Common\Credential;
use TencentCloud\Common\Exception\TencentCloudSDKException;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Profile\HttpProfile;
use TencentCloud\Sms\V20210111\Models\SendSmsRequest;
use TencentCloud\Sms\V20210111\SmsClient;

class TencentSms extends AbstractSms
{

    private $endpoint;

    protected function getDefaultCredentials(): array
    {
        return [
            'secretID' => config('sms.tencent.secret_id') ?: config('vkservice.tencent.secret_id'),
            'secretKey' => config('sms.tencent.secret_key') ?: config('vkservice.tencent.secret_key'),
        ];
    }

    protected function setHttpProfile(){
        $httpProfile = new HttpProfile();
        $httpProfile->setEndpoint($this->endpoint);
        $clientProfile = new ClientProfile();
        $clientProfile->setHttpProfile($httpProfile);
        return $clientProfile;
    }
    /**
     * 发送验证码
     * app("TencentCloud")->sendSms($params);
     * @throws SmsException
     */
    public function sendSms($params): string
    {
        $this->endpoint = "sms.tencentcloudapi.com";
        $config = config("sms.tencent");
        try {
            $client = new SmsClient(new Credential($this->secretID, $this->secretKey)
                , $config["region"]
                , $this->setHttpProfile()
            );

            $req = new SendSmsRequest();

            $templateConfig = $this->getTemplate($config['template'] ?? [], $params['template']);
            $mobile = $this->normalizeMobiles($params['mobile']);

            $reqArr = array(
                "PhoneNumberSet" => $mobile,
                "SmsSdkAppId" => $config["appid"],
                "SignName" => $config["sign"],
                "TemplateId" => $templateConfig["code"],
            );
            if (isset($params["param"]) || !empty($templateConfig["variables"])){
                $param = $this->getTemplateParamSet($templateConfig, $params["param"] ?? []);
                $reqArr["TemplateParamSet"] = array_map('strval', $param);
            }
//            var_dump($reqArr);die;
            $req->fromJsonString(json_encode($reqArr));
            $resp = $client->SendSms($req);
            $errorArr = array();
            foreach ($resp->SendStatusSet as $item){
                if ($item->Code !== "Ok"){
                    $errorArr[] = "失败手机号：" . $item->PhoneNumber . "，原因：" . $item->Message. "-";
                }
            }
            if (!empty($errorArr)){
                throw new SmsException(json_encode($errorArr, JSON_UNESCAPED_UNICODE));
            }
            return "success";
        }catch(TencentCloudSDKException $e) {
            throw new SmsException($e->getMessage());
        }
    }

}
