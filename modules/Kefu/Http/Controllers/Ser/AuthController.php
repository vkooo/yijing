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

namespace Modules\Kefu\Http\Controllers\Ser;


use App\Exceptions\GlobalException;
use App\Http\Controllers\Admin\BaseController;
use Illuminate\Http\Request;
use Modules\Kefu\Services\SerKefuService;

class AuthController extends BaseController
{

    private $messages = [
        "account.required" => '账号不能为空',
        'password.required' => '密码不能为空',
        'code.required' => '验证码不能为空',
        'uuid.required' => '操作失误',
    ];

    public function __construct(SerKefuService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    /**
     * 会员手机密码登录
     *
     * @throws GlobalException
     */
    public function login(Request $request){

        $rules = [
            'account' => "required",
            'password' => 'required',
            'code' => 'required',
            'uuid' => 'required',
        ];
        VkValidator($rules, $this->messages);

        if (!captcha_api_check($request->input("code"), $request->input("uuid"), "math")){
            throw new GlobalException("验证码错误");
        }

        return success($this->service->login($request->only(["account", "password"])));
    }
    /**
     * 会员资料
     *
     */
    public function info(Request $request){

        return success($this->service->info($request->input("kefu")));
    }

    public function getCaptcha(Request $request){
        $result = app('captcha')->create('math', true);
        return success($result);
    }


    public function logout(): \Illuminate\Http\JsonResponse
    {
        $this->service->logout();
        return success();
    }
}
