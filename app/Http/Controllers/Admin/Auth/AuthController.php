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

use App\Http\Controllers\Admin\BaseController;
use App\Http\Requests\Admin\Auth\LoginRequest;
use App\Services\System\Auth\SystemAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AuthController extends BaseController
{
    public function __construct(SystemAuthService $authService)
    {
        parent::__construct();

        $this->service = $authService;
    }

    public function getCaptcha(Request $request){
        $result = app('captcha')->create('math', true);
        return success($result);
    }

    public function info(Request $request){
        return success([
            'userInfo'=> $request->user
        ]);
    }
    public function login(LoginRequest $request){
        return success([
            'token'=>$this->service->login()
        ]);
    }
    public function logout(): \Illuminate\Http\JsonResponse
    {
        $this->service->logout();
        return success();
    }
    public function getRouters(Request $request): \Illuminate\Http\JsonResponse
    {

        $getRouters = getRouters($request->user);

        $routers = [];

        foreach ($getRouters as $item){
            if ($item["path"] == "/addons" && $item["perms"] == "addons") {
                $children = getUserModule($request->user);
                if (!empty($children)){
                    $item["children"] = $children;
                    $first = reset($children);
                    $item["redirect"] = $first["path"];
                    $item["subShow"] = true;
                    $routers[] = $item;
                }
            }else{
                $routers[] = $item;
            }
        }
//        $routers =  array_merge(getRouters($request->user), );

        return success($routers);
    }
}
