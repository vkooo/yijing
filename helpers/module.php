<?php

use App\Models\Auth\Menu;
use Nwidart\Modules\Facades\Module;

/**
 * 获取当前用户可见的插件路由。
 */
function getUserModule($user): array
{
    if (!is_array($user)) {
        $user = $user->toArray();
    }

    $auths = isset($user['auths']) && is_array($user['auths']) ? $user['auths'] : [];
    $isSuper = in_array('*:*:*', $auths, true);
    $modules = [];

    foreach (Module::allEnabled() as $key => $module) {
        $router = getModuleConfig($key)['router'];
        if (!$isSuper && !in_array($router['perms'], $auths, true)) {
            continue;
        }

        $children = [];
        foreach ($router['children'] as $child) {
            // type=3 是按钮权限，不应作为前端路由返回。
            if ((int) ($child['type'] ?? 2) === 3) {
                continue;
            }
            if (!$isSuper && !in_array($child['perms'], $auths, true)) {
                continue;
            }
            $children[] = formatUserModuleRoute($child, $auths, $isSuper);
        }

        // 有菜单定义的插件必须至少存在一个有权限的可见子菜单。
        if (!empty($router['children']) && empty($children)) {
            continue;
        }

        $router['type'] = 2;
        $router['children'] = $children;
        $router['alwaysShow'] = !empty($children);
        $router['meta'] = [
            'perms' => $router['perms'],
            'title' => $router['title'],
            'root_id' => getAddonsId(),
        ];
        $modules[] = $router;
    }

    return $modules;
}

/**
 * 将插件节点转换为前端路由，并继续过滤无权限的菜单子节点。
 */
function formatUserModuleRoute(array $item, array $auths, $isSuper): array
{
    $route = [
        'path' => $item['path'] ?? '',
        'title' => $item['title'] ?? '',
        'component' => ltrim($item['component'] ?? ($item['path'] ?? ''), '/'),
        'type' => isset($item['type']) ? (int) $item['type'] : 2,
        'hidden' => isset($item['hidden']) ? (int) $item['hidden'] : 0,
        'id' => $item['id'],
        'pid' => $item['pid'],
        'meta' => [
            'perms' => $item['perms'],
            'title' => $item['title'] ?? '',
            'noCache' => true,
            'root_id' => getAddonsId(),
        ],
    ];

    $children = [];
    foreach ($item['children'] ?? [] as $child) {
        if ((int) ($child['type'] ?? 2) === 3) {
            continue;
        }
        if (!$isSuper && !in_array($child['perms'], $auths, true)) {
            continue;
        }
        $children[] = formatUserModuleRoute($child, $auths, $isSuper);
    }
    if ($children) {
        $route['children'] = $children;
        $route['alwaysShow'] = true;
    }

    return $route;
}

/**
 * 获取插件权限树。
 */
function formatModuleList(): array
{
    $modules = [];
    foreach (Module::allEnabled() as $key => $module) {
        $modules[] = formatModulePermissionNode(getModuleConfig($key)['router']);
    }
    return $modules;
}

function formatModulePermissionNode(array $item): array
{
    $node = [
        'title' => $item['title'] ?? '',
        'parent_perms' => $item['parent_perms'] ?? null,
        'perms' => $item['perms'],
    ];
    if (!empty($item['children'])) {
        $node['children'] = array_map('formatModulePermissionNode', $item['children']);
    }
    return $node;
}

/**
 * 获取并规范化插件配置。同一请求内使用稳定缓存，避免重复读取文件。
 */
function getModuleConfig($key): array
{
    static $cache = [];

    $key = (string) $key;
    if (!preg_match('/^[A-Za-z0-9_-]+$/', $key)) {
        throw new InvalidArgumentException('插件名称不合法');
    }
    $module = Module::find($key);
    $routerPath = $module?->getExtraPath('Config/router.php');
    if ($routerPath === null || !is_file($routerPath)) {
        throw new RuntimeException("插件 {$key} 缺少路由配置");
    }
    if (isset($cache[$routerPath])) {
        return $cache[$routerPath];
    }

    $router = include $routerPath;
    if (!is_array($router) || empty($router['title']) || empty($router['perms'])) {
        throw new RuntimeException("插件 {$key} 路由配置格式错误");
    }
    $router['children'] = isset($router['children']) && is_array($router['children'])
        ? $router['children']
        : [];
    setModuleRoutersConfig($router);
    $router['pid'] = getAddonsId();

    $config = config(strtolower($key), []);
    if (!is_array($config)) {
        $config = [];
    }
    $config['router'] = $router;
    $cache[$routerPath] = $config;

    return $cache[$routerPath];
}

/**
 * 规范化插件路由、权限和稳定节点 ID。
 */
function setModuleRoutersConfig(array &$router, string $parentId = ''): array
{
    if (empty($router['perms']) || !is_string($router['perms'])) {
        throw new RuntimeException('插件权限标识不能为空');
    }

    if (strpos($router['perms'], 'addons:') !== 0) {
        $router['perms'] = 'addons:' . ltrim($router['perms'], ':');
    }
    $router['id'] = moduleRouteStableId($router['perms']);
    $router['pid'] = $parentId;
    $router['hidden'] = isset($router['hidden']) ? (int) $router['hidden'] : 0;
    $router['type'] = isset($router['type']) ? (int) $router['type'] : 2;
    if (isset($router['path']) && $router['path'] !== '') {
        $path = '/' . ltrim((string) $router['path'], '/');
        $router['path'] = strpos($path, '/addons/') === 0 || $path === '/addons'
            ? $path
            : '/addons' . $path;
    }

    $children = [];
    foreach ($router['children'] ?? [] as $child) {
        if (!is_array($child)) {
            continue;
        }
        $child['parent_perms'] = $router['perms'];
        setModuleRoutersConfig($child, $router['id']);
        $children[] = $child;
    }
    $router['children'] = $children;

    foreach ($children as $child) {
        if (!empty($child['path']) && (int) ($child['type'] ?? 2) !== 3) {
            $router['redirect'] = $child['path'];
            break;
        }
    }

    return $router;
}

function moduleRouteStableId(string $permission): string
{
    return 'addon-' . substr(sha1($permission), 0, 20);
}

/**
 * 获取插件一级菜单在系统菜单中的 ID。
 */
function getAddonsId(): int
{
    return (int) cache()->remember('addons_menu_id', 3600, function () {
        return Menu::where('status', 1)
            ->where('path', '/addons')
            ->where('perms', 'addons')
            ->value('id');
    });
}
