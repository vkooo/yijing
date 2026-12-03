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

namespace App\Services\System;

use App\Exceptions\Exception;
use App\Models\Log\UserAction;
use App\Services\BaseService;

class SystemLogService extends BaseService
{
    public function __construct(UserAction $user_action_log)
    {
        $this->model = $user_action_log;
    }
    public function getUserActionLists(array $input): array
    {
        $result = $this->model->newQuery()->where(function($query) use ($input){
            if (!empty($input['date'])){
                $query->whereBetween('created_at', $input['date']);
            }
        })->with(["user"=> function($query){
            $query->select(["user.id", "user.account"]);
        }]);
        $total = $result->count();
        $result = pageOffset($result);
        $result->orderByDesc("id");
        $list = $result->get();
        return array("total"=> $total, "list"=> $list);
    }
}
