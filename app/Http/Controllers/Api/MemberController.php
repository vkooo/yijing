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

use App\Models\Finance\Bankcard;
use App\Services\Finance\BankcardService;
use App\Services\Member\MemberBankcardService;
use App\Services\Member\MemberService;
use Illuminate\Http\Request;

class MemberController extends ApiController
{
    private $messages = [
        "mobile.required" => '手机号不能为空',
        "mobile.unique" => '手机号已存在',
        'password.required' => '密码不能为空',
        'code.required' => '验证码不能为空',
        'realname.required' => '姓名不能为空',
        'idcard.required' => '身份证不能为空',
        'bankcard_id.required' => '收款银行不能为空',
    ];

    public function __construct(MemberService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    /**
     * 银行卡列表
     * @ApiMethod (GET)
     */
    public function bankcardLists(Request $request): \Illuminate\Http\JsonResponse
    {
        $input = $request->input();
        $input["member_id"] = $input["member"]["id"];
        $lists = app(MemberBankcardService::class)->lists($input);

        return success($lists);
    }

    /**
     * 银行卡
     * @ApiMethod (GET)
     */
    public function bankcardInit(Request $request): \Illuminate\Http\JsonResponse
    {
        $lists = app(BankcardService::class)->selectList(array(
            "status"=> 1,
        ));
        $bankcard = app(MemberBankcardService::class)->findById($request->get("id"));

        return success(array(
            "lists"=> $lists,
            "bankcard"=> $bankcard,
        ));
    }

    /**
     * 添加银行卡
     * @ApiMethod (POST)
     */
    public function bankcardSubmit(Request $request): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'bankcard_id' => 'required',
            "realname"=> "required",
            "mobile"=>  "required",
        ];
        VkValidator($rules, $this->messages);
        $input = $request->input();
        $member_id = $input["member"]["id"];
        $input["member_id"] = $member_id;
        $app = app(MemberBankcardService::class);
//        $data = $app->getDefault($member_id);
        if ($input["default"] == 1){
            $app->getModel()->where("member_id", $member_id)->update(["default" => 2]);
        }
        if ($input["id"])
            $app->update($input);
        else
            $app->create($input);

        return success();
    }

}
