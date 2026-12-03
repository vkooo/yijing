<?php

namespace App\Services\System\Auth;

use App\Events\UserEvent;
use App\Exceptions\GlobalException;
use App\Models\Auth\User;
use App\Services\BaseService;

class SystemAuthService extends BaseService
{
    public function __construct(User $user)
    {
        $this->model = $user;
    }

    /**
     * @throws GlobalException
     */
    public function login()
    {
        $input = request(['uuid', "code"]);
        if (!captcha_api_check($input["code"], $input["uuid"], "math")){
            throw new GlobalException("验证码错误");
        }
        if (!$token = auth('admin')->attempt(request(['account', 'password']))) {
            throw new GlobalException("密码错误！");
        }
        $user = auth('admin')->user();
        if ($user['status'] == 2) {
            throw new GlobalException("账号已被锁定请联系管理员");
        }
        request()->offsetSet('user', $user);

        PermissionCacheService::forgetUser($user->id);

        event(new UserEvent("登陆"));

        return $token;
    }

    public function logout()
    {
        $userId = request("user")->id;

        PermissionCacheService::forgetUser($userId);

        event(new UserEvent("退出登陆"));
        auth('admin')->logout();
    }
}
