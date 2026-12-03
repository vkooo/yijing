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
use App\Rules\PhoneNumberRule;
use App\Services\Finance\BankcardService;
use App\Services\Member\AuthService;
use App\Services\Member\MemberBankcardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Psr\SimpleCache\InvalidArgumentException;

class AuthController extends ApiController
{
    private $messages = [
        "account.required" => '账号不能为空',
        "mobile.required" => '手机号不能为空',
        "mobile.unique" => '手机号已存在',
        'password.required' => '密码不能为空',
        'code.required' => '验证码不能为空',
        'realname.required' => '姓名不能为空',
        'idcard.required' => '身份证不能为空',
    ];

    public function __construct(AuthService $authService)
    {
        parent::__construct();

        $this->service = $authService;
    }

    public function getCaptcha(Request $request){
        $result = app('captcha')->create('math', true);
        return success($result);
    }

    /**
     * 会员资料
     *
     */
    public function info(Request $request){

        return success($this->service->info($request->input("member")));
    }

    /**
     * 会员注册
     *
     * @ApiMethod (POST)
     * @param Request $request
     * @return JsonResponse
     * @throws GlobalException
     */
    public function register(Request $request){

        if (!validMobile($request->input("mobile"))) {
            throw new GlobalException("手机号不正确");
        }
        $rules = array(
            'mobile' => 'required|unique:member,mobile',
            'password' => 'required',
        );

        VkValidator($rules, $this->messages);

        $member = $this->service->register($request->only(["mobile", "password"]));
        return success($member);
    }

    /**
     * 会员手机密码登录
     *
     * @ApiMethod (POST)
     * @param string $mobile 手机号
     * @param string $password 密码
     * @throws GlobalException
     */
    public function login(Request $request){

        $rules = [
            'account' => "required",
            'password' => 'required',
        ];
        VkValidator($rules, $this->messages);

        return success($this->service->login($request->only(["account", "password"])));
    }

    /**
     * 会员手机验证码登录
     *
     * @ApiMethod (POST)
     * @param string $mobile 手机号
     * @param string $code 验证码
     * @throws GlobalException
     */
    public function loginBySms(Request $request): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'mobile' => new PhoneNumberRule,
            'code' => 'required',
        ];
        VkValidator($rules, $this->messages);
        return success($this->service->loginBySms($request->only(["mobile", "code"])));
    }

    /**
     * 获取登录验证码
     * @throws GlobalException
     * @throws InvalidArgumentException|\App\Exceptions\SmsException
     */
    public function getLoginSmsCode(Request $request): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'mobile' => new PhoneNumberRule
        ];
        VkValidator($rules);
        $response = $this->service->getSmsCode($request->input("mobile"));
        return success($response);
    }

    /**
     * 微信公众号授权登录
     * @ApiMethod (POST)
     * @throws GlobalException
     */
    public function wechatOfficial(Request $request): \Illuminate\Http\JsonResponse
    {
        $member = $this->service->wechatOfficialOauth($request->only("code"));
        return success($member);
    }

    /**
     * 微信小程序授权登录
     * @ApiMethod (POST)
     * @throws GlobalException
     */
    public function wechatMini(Request $request): \Illuminate\Http\JsonResponse
    {
        $member = $this->service->wechatMiniOauth($request->only("code"));
        return success($member);
    }

    /**
     * 微信获取小程序手机号
     * @ApiMethod (POST)
     * @throws GlobalException
     */
    public function wechatMiniMobile(Request $request): \Illuminate\Http\JsonResponse
    {
        $member = $this->service->wechatMiniMobileOauth($request->only("code", "encryptedData", "iv"));
        return success($member);
    }

    /**
     * 微信app授权登录
     * @ApiMethod (POST)
     * @throws GlobalException
     */
    public function wechatApp(Request $request): \Illuminate\Http\JsonResponse
    {
        $member = $this->service->wechatAppOauth($request->only(["access_token", "openid"]));
        return success($member);
    }


    /**
     * 修改用户资料
     *
     */
    public function setProfile(Request $request)
    {
        $only = $request->only(["avatar", "nickname", "realname", "mobile", "birthday", "address", "address_code"]);
        $this->service->setProfile($only);

        return success();
    }

    /**
     * 修改用户手机号
     *
     */
    public function setMobile(Request $request)
    {
        $only = $request->only(["newMobile", "code"]);
        $rules = [
            'mobile' => new PhoneNumberRule,
            'code' => 'required',
        ];
        VkValidator($rules, $this->messages);
        $this->service->setMobile($only);

        return success();
    }

    /**
     * 修改用户密码
     *
     */
    public function setPassword(Request $request)
    {
        $only = $request->only(["password", "code"]);
        $rules = [
            'mobile' => new PhoneNumberRule,
            'password' => 'required',
        ];
        VkValidator($rules, $this->messages);
        $this->service->setPassword($only);

        return success();
    }

    /**
     * 修改用户密码
     *
     */
    public function setPayPassword(Request $request)
    {
        $only = $request->only(["password", "code"]);
        $rules = [
            'mobile' => new PhoneNumberRule,
            'password' => 'required',
        ];
        VkValidator($rules, $this->messages);
        $this->service->setPayPassword($only);

        return success();
    }

    /**
     * 实名认证
     *
     */
    public function getRealname(Request $request): JsonResponse
    {
        return success($this->service->getRealname());
    }

    /**
     * 实名认证
     *
     */
    public function setRealName(Request $request): JsonResponse
    {
        $rules = [
            'realname' => 'required',
            'idcard' => 'required',
        ];
        VkValidator($rules, $this->messages);
        $this->service->setRealName($request->only([
            "realname",
            "idcard",
            "front_card",
            "back_card",
        ]));

        return success("", "操作成功");
    }

    /**
     * 设置支付宝账户
     */
    public function setAliAccount(Request $request): JsonResponse
    {
        $rules = [
            'ali_account' => 'required',
        ];
        VkValidator($rules, $this->messages);
        $this->service->setAliAccount($request->only([
            "ali_account",
        ]));

        return success("", "操作成功");
    }

    public function faceVerifyStatus(): JsonResponse
    {
        return success(app(\App\Services\Member\MemberFaceVerifyService::class)->status(request('member')));
    }

    public function faceVerifyInit(Request $request): JsonResponse
    {
        $service = app(\App\Services\Member\MemberFaceVerifyService::class);
        return success($service->init(request('member'), $request->only([
            'scene', 'meta_info', 'metaInfo', 'return_url'
        ])));
    }

    public function faceVerifyResult(Request $request): JsonResponse
    {
        $service = app(\App\Services\Member\MemberFaceVerifyService::class);
        return success($service->result(request('member'), $request->only([
            'scene', 'record_id', 'certify_id', 'certifyId'
        ])));
    }

    /**
     * 第三方登录
     *
     *  string $platform 平台名称
     *  string $code     Code码
     * @throws GlobalException
     */

//    public function third(Request $request)
//    {
//        $rules = [
//            'platform' => 'required|in:i,2,3',
//            'code' => 'required',
//        ];
//
//        VkValidator($rules, $this->messages);
//        $platform = $request->input("platform");
//        $code = $request->input("code");
//
//    }

    /**
     * 退出登录
     * @ApiMethod (POST)
     */
    public function logout(): \Illuminate\Http\JsonResponse
    {
        $this->service->logout();
        return success();
    }

}
