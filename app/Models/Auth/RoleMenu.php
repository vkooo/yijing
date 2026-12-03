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
use App\Services\System\Auth\SystemMenuService;

class RoleMenu extends BaseModel
{
    public $timestamps = false;
    protected $table         = 'role_menu';		                // 为模型指定表名
    protected $primaryKey    = 'id';
    protected $fillable = [
        'role_id', 'menu_id'
    ];

    public function saveMenu($roleId, $menuIds)
    {
        $menuList = getUserMenu(request("user"));
        $menu_ids = array_column($menuList, 'id');
        $menuIds = array_values(array_unique(array_map('intval', (array) $menuIds)));
        $auth_intersect = array_values(array_intersect($menu_ids, $menuIds));
        $auth_diff = array_diff($menu_ids, $menuIds);

        $existing = self::whereRoleId($roleId)
            ->whereIn('menu_id', $menu_ids)
            ->pluck('menu_id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->all();

        $insertIds = array_diff($auth_intersect, $existing);
        if (!empty($insertIds)) {
            $rows = [];
            foreach ($insertIds as $menuId) {
                $rows[] = ['menu_id' => $menuId, 'role_id' => $roleId];
            }
            self::insert($rows);
        }

        if (!empty($auth_diff)) {
            self::whereRoleId($roleId)->whereIn('menu_id', $auth_diff)->delete();
        }
    }

}
