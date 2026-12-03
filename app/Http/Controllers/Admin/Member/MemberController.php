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

namespace App\Http\Controllers\Admin\Member;

use App\Http\Controllers\Admin\BaseController;
use App\Services\Member\MemberService;
use Illuminate\Http\Request;

class MemberController extends BaseController
{
    private $messages = [
        'level.exists' => '等级不能存在',
        'level.numeric' => '等级错误错误',
    ];
    public function __construct(MemberService $memberService)
    {
        parent::__construct();

        $this->service = $memberService;
    }

    public function update(): \Illuminate\Http\JsonResponse
    {
        $rules = array();

        if (request("level")) $rules['level'] = 'numeric|exists:member_level,id';
        VkValidator($rules, $this->messages);
        return parent::update();
    }

    public function setMoney(Request $request): \Illuminate\Http\JsonResponse
    {
        return success($this->service->setMoney($request->only(["data", "status", "id", "memo"])));
    }
    public function setScore(Request $request): \Illuminate\Http\JsonResponse
    {
        return success($this->service->setScore($request->only(["data", "status", "id", "memo"])));
    }

    public function setCommission(Request $request): \Illuminate\Http\JsonResponse
    {
        return success($this->service->setCommission($request->only(["data", "status", "id", "memo"])));
    }

    public function setPassword(Request $request): \Illuminate\Http\JsonResponse
    {
        return success($this->service->setPassword($request->only(["password", "confirmPassword", "id"])));
    }

    public function setLevel(Request $request): \Illuminate\Http\JsonResponse
    {
//        $data = array(
//            "id"=> $request->input("id"),
//            "level_id"=> $request->input("level_id")? $request->input("level_id"): 0
//        );
//        $this->service->update($data);
//        return success();
        $data = $request->only(["id", "level_id"]);
        return success($this->service->setLevel($data));
    }

    public function setAgent(Request $request): \Illuminate\Http\JsonResponse
    {
        return success($this->service->setAgent($request->only([
            "id",
            "parent_id",
        ])), "操作成功");
    }

    /**
     * 关系图
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function relationGraph($id): \Illuminate\Http\JsonResponse
    {
        return success($this->service->relationGraph($id), "操作成功");
    }
}
