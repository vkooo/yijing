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

namespace App\Http\Controllers\Admin;

use App\Services\System\SystemAddonsService;
use Illuminate\Http\Request;

class AddonsController extends BaseController
{

    public function __construct(SystemAddonsService $service)
    {
        parent::__construct();

        $this->service = $service;
    }

    public function lists(): \Illuminate\Http\JsonResponse
    {
        $getUserModule = getUserModule(request("user"));

        return success($getUserModule);
    }

    public function getPermsByRoleId($roleId): \Illuminate\Http\JsonResponse
    {
        $getUserModule = $this->service->getPermsByRoleId($roleId, request("user"));

        return success($getUserModule);
    }

    public function savePermsByRoleId(Request $request): \Illuminate\Http\JsonResponse
    {
        $this->service->savePerms(
            $request->only(["role_id", "userPerms"]),
            request('user')
        );

        return success();
    }
}
