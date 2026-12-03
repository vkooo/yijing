<?php

namespace App\Services\System;

use App\Exceptions\GlobalException;
use App\Models\Auth\Role;
use App\Models\Auth\RoleModule;
use App\Services\BaseService;
use App\Services\System\Auth\PermissionCacheService;
use Illuminate\Support\Facades\DB;
use Nwidart\Modules\Facades\Module;

class SystemAddonsService extends BaseService
{
    public function __construct(RoleModule $roleModule)
    {
        $this->model = $roleModule;
    }

    public function getPermsByRoleId($roleId, $user): array
    {
        $roleId = $this->validateRoleId($roleId);
        $storedPerms = $this->model->newQuery()
            ->where('role_id', $roleId)
            ->pluck('perms')
            ->all();

        $auths = $this->userAuths($user);
        $isSuper = in_array('*:*:*', $auths, true);
        $modules = [];
        $visiblePermissions = [];

        foreach ($this->activeModuleRouters() as $router) {
            if (!$isSuper && !in_array($router['perms'], $auths, true)) {
                continue;
            }
            $visibleRouter = $isSuper ? $router : $this->filterRouterByAuths($router, $auths);
            $modules[] = $visibleRouter;
            $this->indexPermissions($visibleRouter, $visiblePermissions);
        }

        $storedPerms = array_values(array_filter($storedPerms, function ($permission) use ($visiblePermissions) {
            return array_key_exists($permission, $visiblePermissions);
        }));

        return [
            'modules' => $modules,
            'userPerms' => $storedPerms,
        ];
    }

    public function savePerms(array $params, $user)
    {
        $roleId = $this->validateRoleId($params['role_id'] ?? null);
        $requestedPerms = $params['userPerms'] ?? [];
        if (!is_array($requestedPerms)) {
            throw new GlobalException('插件权限格式不正确');
        }

        $allPermissions = [];
        foreach ($this->activeModuleRouters() as $router) {
            $this->indexPermissions($router, $allPermissions);
        }

        $auths = $this->userAuths($user);
        $isSuper = in_array('*:*:*', $auths, true);
        $normalized = [];

        foreach (array_unique(array_map('strval', $requestedPerms)) as $permission) {
            if (!array_key_exists($permission, $allPermissions)) {
                throw new GlobalException("插件权限不存在或插件未启用：{$permission}");
            }
            if (!$isSuper && !in_array($permission, $auths, true)) {
                throw new GlobalException("不能分配当前账号未拥有的插件权限：{$permission}", 403);
            }

            $current = $permission;
            while ($current !== null && array_key_exists($current, $allPermissions)) {
                if (!$isSuper && !in_array($current, $auths, true)) {
                    throw new GlobalException("不能分配当前账号未拥有的插件权限：{$current}", 403);
                }
                $normalized[$current] = true;
                $current = $allPermissions[$current];
            }
        }

        $permissions = array_keys($normalized);
        sort($permissions, SORT_STRING);

        DB::transaction(function () use ($roleId, $permissions) {
            $this->model->newQuery()->where('role_id', $roleId)->delete();
            if (!$permissions) {
                return;
            }

            $now = date('Y-m-d H:i:s');
            $rows = array_map(function ($permission) use ($roleId, $now) {
                return [
                    'role_id' => $roleId,
                    'perms' => $permission,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }, $permissions);
            $this->model->newQuery()->insert($rows);
        });

        PermissionCacheService::invalidateAll();
    }

    private function activeModuleRouters(): array
    {
        $routers = [];
        foreach (Module::allEnabled() as $key => $module) {
            $routers[] = getModuleConfig($key)['router'];
        }
        return $routers;
    }

    /**
     * 构建 permission => parent_permission 索引。
     */
    private function indexPermissions(array $node, array &$index, $parent = null)
    {
        $permission = $node['perms'];
        $index[$permission] = $parent;
        foreach ($node['children'] ?? [] as $child) {
            $this->indexPermissions($child, $index, $permission);
        }
    }

    private function filterRouterByAuths(array $node, array $auths): array
    {
        $children = [];
        foreach ($node['children'] ?? [] as $child) {
            if (!in_array($child['perms'], $auths, true)) {
                continue;
            }
            $children[] = $this->filterRouterByAuths($child, $auths);
        }
        $node['children'] = $children;
        return $node;
    }

    private function userAuths($user): array
    {
        if (is_array($user)) {
            return isset($user['auths']) && is_array($user['auths']) ? $user['auths'] : [];
        }
        return isset($user->auths) && is_array($user->auths) ? $user->auths : [];
    }

    private function validateRoleId($roleId): int
    {
        $roleId = filter_var($roleId, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if (!$roleId || !Role::query()->whereKey($roleId)->exists()) {
            throw new GlobalException('角色不存在');
        }
        if ((int) $roleId === 1) {
            throw new GlobalException('不可更改超级管理员');
        }
        return (int) $roleId;
    }
}
