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

namespace App\Models\Log;

use App\Models\Auth\User;
use App\Models\BaseModel;

class UserAction extends BaseModel
{
    protected $table         = 'user_action_log';		                // 为模型指定表名
    protected $primaryKey    = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id', 'title', 'ip', 'action', 'timing', 'method', 'url', 'params', 'user_agent',"user_name"
    ];
    /**
     * 记录行为日志
     * @author 喂喂喂
     */
    public static function record($title = '')
    {
        $route = request()->route();
        $user = request("user");
        $user_id = $user->id;
        if ($user_id) {
            $action = $route->getAction();
            $params = request()->all()??[];
            unset($params['user']);
             // 日志数据
             $data = [
                 'user_id' => $user_id,
                 'action' => $action['controller'],
                 'method' => request()->method(),
                 'url' => request()->url(), // 获取完成URL
                 'params' => json_encode($params),
                 'title' => !empty($title) ? $title : '操作日志',
                 'ip' => get_client_ip(),
                 'timing' => round(microtime(true) - LARAVEL_START,3),
                 'user_agent' => request()->server('HTTP_USER_AGENT'),
             ];
             // 日志入库
             self::create($data);
        }
    }

    public function user(){
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}
