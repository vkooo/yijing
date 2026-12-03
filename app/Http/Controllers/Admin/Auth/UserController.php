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

namespace App\Http\Controllers\Admin\Auth;

use App\Exceptions\GlobalException;
use App\Http\Controllers\Admin\BaseController;
use App\Services\System\Auth\SystemUserService;
use Hash;
use Illuminate\Http\Request;

class UserController extends BaseController
{
    private $messages = [
        'account.unique' => '用户已存在',
        'account.required' => '用户不能为空',
        'password.required' => '密码不能为空',
        'password.min' => '密码必须5到12位',
        'password.max' => '密码必须5到12位',
        'id.exists' => '账号不存在',
        "mobile.min" => '手机号不正确',
        "mobile.max" => '手机号不正确',
    ];

    public function __construct(SystemUserService $userService)
    {
        parent::__construct();

        $this->service = $userService;
    }
    public function create(): \Illuminate\Http\JsonResponse
    {
        $rules = [
            'account' => 'required|unique:user,account|max:50',
            'password' => 'required|min:5|max:15',
        ];
        if (request("mobile")){
            $rules['mobile'] = 'required|min:11|max:11';
        }
        VkValidator($rules, $this->messages);

        return parent::create();
    }

    public function updateInfo()
    {
        $only = request()->only(["nickname", "mobile", "email"]);
        $this->service->updateInfo($only);
        return success();
    }

    public function updateUserPwd()
    {
        $rules = [];
        $rules['oldPassword'] = 'required|min:5|max:15';
        $rules['newPassword'] = 'required|min:5|max:15';
        VkValidator($rules, $this->messages);

        $only = request()->only(["oldPassword", "newPassword"]);
        $user = request("user");
        if(!Hash::check($only['oldPassword'], $user->password)){
            return error("密码验证错误");
        }

        $this->service->updateInfo([
            "password"=> Hash::make($only["newPassword"])
        ]);
        return success();
    }

    public function uploadAvatar(Request $request)
    {
        $avatar = $this->service->uploadAvatar($request->file("file"));
        return success($avatar);
    }

    /**
     * @throws GlobalException
     */
    public function update(): \Illuminate\Http\JsonResponse
    {
        $rules = [];
        if (request()->get("id")){
            $rules['id'] = 'required|exists:user,id|numeric';
        }
        if (request("password")){
            $rules['password'] = 'required|min:5|max:15';
        }
        if (request("mobile")){
            $rules['mobile'] = 'required|min:11|max:11';
        }
        VkValidator($rules, $this->messages);

        return parent::update();
    }
    public function delete($ids = null): \Illuminate\Http\JsonResponse
    {
        $ids = implode(",", array_filter(explode(",", $ids), function($value) {
            return $value != 1;
        }));
        return parent::delete($ids);
    }

}
