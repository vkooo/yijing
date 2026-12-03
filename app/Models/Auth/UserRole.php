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

namespace App\Models\Auth;

use App\Models\BaseModel;

class UserRole extends BaseModel
{
    protected $table         = 'user_role';
    public $timestamps = false;
    protected $primaryKey    = 'id';
    protected $fillable = [
        'role_id', 'user_id'
    ];

    public function saveRole($userId, $role){

        $roleList = getRoles(request("user")->id);
        $role = array_values(array_unique(array_map('intval', (array) $role)));

        $role_ids = array_column($roleList, 'id');
        $role_intersect = array_values(array_intersect($role_ids, $role));
        $role_diff = array_diff($role_ids, $role);

        $existing = self::whereUserId($userId)
            ->whereIn('role_id', $role_ids)
            ->pluck('role_id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->all();

        $insertIds = array_diff($role_intersect, $existing);
        if (!empty($insertIds)) {
            $rows = [];
            foreach ($insertIds as $roleId) {
                $rows[] = ['role_id' => $roleId, 'user_id' => $userId];
            }
            self::insert($rows);
        }

        if (!empty($role_diff)) {
            self::whereUserId($userId)->whereIn('role_id', $role_diff)->delete();
        }
    }

    /**
     * 获取当前用户权限
     * @param $userId
     * @param array $field
     * @param array $where
     * @return array
     */
    public static function getPerms($userId, array $field = ["menu.*"], array $where = []): array
    {
        return self::select($field)
            ->where('user_role.user_id', $userId)
            ->where('role.status', 1)
            ->where($where)
            ->join('role', 'role.id', '=', 'user_role.role_id')
            ->join('role_menu', 'role.id', '=', 'role_menu.role_id')
            ->join('menu', 'menu.id', '=', 'role_menu.menu_id')
            ->distinct()
            ->orderBy("menu.sort")->orderBy("menu.id")
            ->get()
            ->toArray();
    }
}
