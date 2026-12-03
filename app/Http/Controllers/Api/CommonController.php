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

namespace App\Http\Controllers\Api;

use App\Exceptions\GlobalException;
use App\Exceptions\SmsException;
use App\Rules\PhoneNumberRule;
use App\Services\Attachment\AttachmentService;
use App\Services\System\SystemCommonService;
use App\Utils\SmsUtil;
use Illuminate\Http\Request;
use Modules\Article\Services\Admin\ArticleService;
use Psr\SimpleCache\InvalidArgumentException;

class CommonController extends ApiController
{

    private $smsUtil;

    public function __construct(SmsUtil $smsUtil, SystemCommonService $service)
    {
        parent::__construct();

        $this->smsUtil = $smsUtil;
        $this->service = $service;
    }

    public function website(Request $request): \Illuminate\Http\JsonResponse
    {
        $vksystem = config("vksystem");
        $finance = config("finance");

        $vksystem["withdraw"]["desc"] = explode(PHP_EOL, $vksystem["withdraw"]["desc"]);
        unset($vksystem["withdraw"]["method"]);
        $vksystem["balance"]["recharge_desc"] = $vksystem["balance"]["recharge_desc"]? explode(PHP_EOL, $vksystem["balance"]["recharge_desc"]): [];

        $config = vk_config(
            "system_config_basic_name",
            "system_config_basic_beian",
            "system_config_basic_wap_logo",
            "agreement_config_about",
            "agreement_config_user",
            "agreement_config_privacy"
        );

        $arr = array(
            "name"=> $config["system_config_basic_name"],
            "beian"=> $config["system_config_basic_beian"],
            "logo"=> $config["system_config_basic_wap_logo"],
            "userAgreement"=> $config["agreement_config_user"],
            "privacyPolicy"=> $config["agreement_config_privacy"],
            "about"=> $config["agreement_config_about"],
            "tabbar"=> config("diy.tabbar"),
            "balance"=> $vksystem["balance"],
            "withdraw"=> $vksystem["withdraw"],
            "paylist"=> app(\App\Services\Finance\PaymentChannelService::class)->enabled(),
        );
        return success($arr);
    }

    public function address(): \Illuminate\Http\JsonResponse
    {
        return success($this->service->getAddress());
    }

    /**
     * @throws GlobalException
     */
    public function upload(Request $request): \Illuminate\Http\JsonResponse
    {
        $upload = app(AttachmentService::class)->upload($request->file("file"));
        return success($upload);
    }

    public function article($id): \Illuminate\Http\JsonResponse
    {
        return success(app(ArticleService::class)->findById($id));
    }

    public function configRichText($key): \Illuminate\Http\JsonResponse
    {
        $configMap = [
            "agreement_config_user",
            "agreement_config_privacy",
            "agreement_config_about"
            , "agreement_config_personal_collection"
            , "agreement_config_third_sharing"
            , 'agreement_config_vip_rules'
            , "agreement_config_owners_must_read"
            , "agreement_config_about_haozhu"
            , "agreement_config_third_sharing_haozhu"
            , "agreement_config_privacy_haozhu"
            , "agreement_config_user_haozhu"
            , "agreement_config_personal_collection_haozhu"
            , "agreement_config_hosting_haozhu"

        ];

        if (!in_array($key, $configMap)) {
            return error('非法访问');
        }
        return success(vk_config($key));
    }

    /**
     * 获取手机验证码
     * @throws GlobalException
     * @throws InvalidArgumentException
     * @throws SmsException
     */
    public function sendSmsCode($template, Request $request): \Illuminate\Http\JsonResponse
    {
        $mobile = $request->input("mobile");

        $validator = validator([
            "template" => $template,
            "mobile" => $mobile,
        ], [
            'mobile' => new PhoneNumberRule,
            "template" => "required",
        ], [
            'template.required' => '短信模版不能为空',
        ]);
        if ($validator->fails()){
            throw new GlobalException($validator->errors()->first());
        }
        $this->smsUtil->sendCode($mobile, $template);
        return success();
    }

}
