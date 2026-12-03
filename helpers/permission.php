<?php

use App\Events\UserEvent;
use App\Exceptions\GlobalException;
use App\Models\Auth\Menu;
use App\Models\Auth\Role;
use App\Models\Auth\RoleModule;
use App\Models\Auth\User;
use App\Models\Auth\UserRole;
use App\Services\System\Auth\PermissionCacheService;
use App\Services\System\Auth\SystemMenuService;
use Ramsey\Uuid\Uuid;
//
//function getPermission(){
//    $actions = request()->route()->getAction();
//    if (!empty($actions['perms'])) {
//        return is_array($actions['perms'])? end($actions['perms']): $actions['perms'];
//    }
//    return false;
//}
//
//function hasPermission($user): bool
//{
//    $perms = getPermission();
//    $name = $perms;
//    $bool = true;
//    if ($perms) {
//        $auths = $user->auths;
//        if (!in_array("*:*:*", $auths)) {
//            if (!in_array($perms, $auths)){
//                $bool = false;
//            }
//        }
//
//        $name = Menu::where('perms', $perms)
//            ->value("name");
//    }
//
//    event(new UserEvent($name));
//
//    return $bool;
//}


function getPermission(){
    $actions = request()->route()->getAction();
    if (!empty($actions['perms'])) {
        if (is_array($actions['perms'])){
            $perms = end($actions['perms']);
            $resetPerms = reset($actions['perms']);
            if ($resetPerms == "addons" && $perms !== "addons"){
                $perms = "addons:{$perms}";
            }
        }else{
            $perms = $actions['perms'];
        }
        return $perms;
    }
    return false;
}

function hasPermission($user): bool
{
    $actions = request()->route()->getAction();
    $perms = getPermission();
    $name = $perms;
    if ($actions["noNeedAuth"]){
        $bool = true;
    }else{
        $bool = true;
        if ($perms) {
            $auths = $user->auths;
            if (!in_array("*:*:*", $auths)) {
                if (!in_array($perms, $auths)){
                    $bool = false;
                }
            }
        }
    }
    if ($perms) {
        $name = Menu::where('perms', $perms)->value("title");
    }
    event(new UserEvent($name));

    return $bool;
}

function getAuths($user)
{
    $cacheKey = PermissionCacheService::key($user->id, 'auths');
    if (!config("app.debug")){
        $auths = Cache::get($cacheKey);
        if ($auths !== null){
            return $auths;
        }
    }

    $perms = array("*:*:*");
    $superUser = UserRole::join('role', 'role.id', '=', 'user_role.role_id')
        ->where("user_role.user_id", $user->id)
        ->where("role.id", 1)
        ->where("role.status", 1)
        ->first();
    if (!$superUser){
        $menus = UserRole::getPerms(
            $user->id,
            ["menu.perms", "menu.title", "menu.sort", "menu.id"],
            [["menu.status", 1]]
        );
        // 过滤掉 perms 为空的项
        $filteredMenus = array_filter($menus, function ($item) {
            return !empty($item["perms"]);
        });

        $perms = array_column($filteredMenus, "perms");

        if ($user->roles){
            $modulePerms = RoleModule::whereIn("role_id", array_column($user->roles, "id"))->pluck('perms')->toArray();
            $perms = array_merge($perms, $modulePerms);
        }
    }
    $auths = array_values(array_unique($perms));

    Cache::put($cacheKey, $auths, PermissionCacheService::CACHE_TTL);
    return $auths;
}

function getRoles($userId)
{
    $cacheKey = PermissionCacheService::key($userId, 'roles');
    if (!config("app.debug")) {
        $roles = Cache::get($cacheKey);
        if ($roles !== null){
            return $roles;
        }
    }

    $user = UserRole::where("user_id", $userId)->where("role_id", 1)->first();
    if ($user){
        $roles = Role::select(["id", "name"])->where("status", 1)
            ->where("id", ">", 1)->get()->unique();
    }else{
        $user = User::with(["role"=> function($query){
            $query->where("role.status", 1)->where("role.id", ">", 1);
        }])->where("id", $userId)->first();
        if (!$user){
            throw new GlobalException("用户不存在");
        }
        $roles = $user->role->unique();
    }
    $arr = $roles->toArray();
    \Cache::put($cacheKey, $arr, PermissionCacheService::CACHE_TTL);
    return $arr;
}

function getUserMenu($user, $where = array()): array
{
    if (!is_array($user)){
        $user = $user->toArray();
    }
    $select = array(
        "menu.title",
        "menu.id",
        "menu.path",
        "menu.perms",
        "menu.icon",
        "menu.noCache",
        "menu.hidden",
        "menu.isFrame",
        "menu.type",
        "menu.component",
        "menu.pid",
        "menu.sort",
    );
    if (!in_array("*:*:*", $user['auths'])) {
        $array_merge = array_merge($where, [["menu.status", 1]]);
        $result = UserRole::getPerms($user['id'], $select, $array_merge);
    }else{
        $result = Menu::where("status", 1)
            ->where($where)
            ->select($select)->orderBy("sort")
            ->orderBy("id")
            ->get()
            ->toArray();
    }
    return $result;
}

/**
 * @param $user // 用户
 * @return array
 */
function getRouters($user): array
{
    $cacheKey = PermissionCacheService::key($user['id'], 'routers');
    if (!config("app.debug")){
        $routers = Cache::get($cacheKey);
        if ($routers !== null){
            return $routers;
        }
    }

    if (!is_array($user)){
        $user = $user->toArray();
    }
    $result = getUserMenu($user);
    $menu_ids_flip = [];
    $rootNodeCache = [];
    $menus = [];
    $nodeMap = array_column($result, null, 'id');

    $menuService = app(SystemMenuService::class);
    foreach ($result as $v) {
        if ($v["type"] == 3) continue;
        if (!isset($menu_ids_flip[$v['id']])) {
            if (empty($v["path"])) {
                $v["path"] = "/route-empty-" . $v['id'];
            }

            $v['meta']['perms'] = $v['perms'] ?? '';
            $v['meta']['title'] = $v['title'];
            $v['meta']['icon'] = $v['icon'];
            $v['meta']['noCache'] = $v['noCache'] == 1;
            $v['meta']['type'] = $v['type'];

            $v['meta']['root_id'] = $menuService->getRootNode(
                $v['id'],
                $nodeMap,
                $rootNodeCache
            );
            $menus[] = $v;
            $menu_ids_flip[$v['id']] = true;
        }
    }
    $routers = app(SystemMenuService::class)->getTrees($menus);
//    Cache::set("user:{$user['id']}:routers", $routers);
    Cache::put($cacheKey, $routers, PermissionCacheService::CACHE_TTL);

    return $routers;
}

/*
 * 当前用户角色的所有路由
 */
function menuTree($user, $where = array()): array
{
    return app(SystemMenuService::class)->getTrees(getUserMenu($user, $where));
}

/**
 * 超级管理员
 * @throws GlobalException
 */
function isSuper($input)
{
    if (isset($input["id"])){
        $id = $input["id"];
        if ($id == 1){
            throw new GlobalException("不可更改超级管理员");
        }
    }
}

/**
 * 验证是否拥有所有权限
 */
function checkSuper($auths = null): bool
{
    if (empty($auths)){
        $auths = request("user")->auths;
    }
    return in_array("*:*:*", $auths);
}
