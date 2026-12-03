<?php
namespace App\Services\System\Auth;

use App\Exceptions\GlobalException;
use App\Models\Auth\Menu;
use App\Models\Auth\UserRole;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;

class SystemMenuService extends BaseService
{
    public function __construct(Menu $menu)
    {
        $this->model = $menu;
    }

    public function lists(array $where = []): array
    {
        $user = request("user");
        $conditions = [];

        if (!empty($where["keyword"])){
            $conditions[] = ["menu.title", "like", '%' . trim($where["keyword"]) . '%'];
        }
        if (array_key_exists("status", $where) && $where["status"] !== '' && $where["status"] !== null){
            $conditions[] = ["menu.status", $where["status"]];
        }

        if (!in_array("*:*:*", $user->auths)) {
            $result = UserRole::getPerms($user->id, ["menu.*"], $conditions);
        }else{
            $result = Menu::where($conditions)
                ->orderBy("sort")->orderBy("id")
                ->get()
                ->toArray();
        }
        return $this->getTrees($result);
    }

    public function getTrees($array): array
    {
        if (empty($array)) return [];

        $menuTypes = config('admin.menus_types');

        $grouped = [];
        foreach ($array as $item) {
            $grouped[$item['pid']][] = $item;
        }

        $visiting = [];
        return $this->buildTreeFast($grouped, 0, 1, $menuTypes, $visiting);
    }

    /**
     * 内部私有的高速递归树生成器
     */
    private function buildTreeFast(array &$grouped, $pid, $level, $menuTypes, array &$visiting): array
    {
        // 如果这个 pid 下没有子节点，直接返回空，无需再遍历！
        if (!isset($grouped[$pid])) {
            return [];
        }

        $arr = [];
        foreach ($grouped[$pid] as $value) {
            if (isset($visiting[$value['id']])) {
                continue;
            }
            $visiting[$value['id']] = true;

            // 基础字段
            $value['name']  = $value['id'] . '_' . $value['title'];
            // 直接从外层传入的数组中取值，不再调用 config()
            $value['type_'] = $menuTypes[$value['type'] - 1]['name'] ?? 'unknown';
            $value['level'] = $level;

            // 递归子菜单 (因为已经通过 grouped 索引了，所以只找直属小弟，极快！)
            $children = $this->buildTreeFast($grouped, $value['id'], $level + 1, $menuTypes, $visiting);

            $hasChildren = !empty($children);
            $childrenCount = $hasChildren ? count($children) : 0;

            if ($hasChildren) {
                $value['children'] = $children;

                // ===== 菜单展开规则 =====
                $shouldShowSub = (
                    ($value['type'] == 1 && $childrenCount >= 2) ||
                    ($value['type'] > 1)
                );

                // 特殊：只有一个且隐藏
                if ($childrenCount === 1 && !empty($children[0]['hidden'])) {
                    $shouldShowSub = false;
                }

                // 一级菜单且只有一个子菜单 → 下钻
                if ($value['type'] == 1 && $childrenCount === 1) {
                    $value['children'] = $children[0]['children'] ?? $children;
                    $shouldShowSub = true;
                }

                $value['alwaysShow'] = $value['subShow'] = $shouldShowSub;

                // ===== redirect 规则 =====
                if (
                    $value['type'] == 1 ||
                    ($value['type'] == 2 && ($children[0]['type'] ?? null) == 2)
                ) {
                    // 确保你当前类里面有 getRedirect 这个方法
                    $value['redirect'] = $this->getRedirect($children);
                }
            }

            $arr[] = $value;
            unset($visiting[$value['id']]);
        }

        return $arr;
    }

    /**
     * 获取重定向链接
     */
    protected function getRedirect($children){
        $redirect = "";
        foreach ($children as $item) {
            if ($item['hidden'] === 0) {
                $redirect = $item['path'];
                break;
            }
        }
        return $redirect;
    }

    /**
     * 获取顶级id
     * @param $nodeId
     * @param $nodeMap
     * @return null
     */
    public function getRootNode($nodeId, $nodeMap, array &$rootNodeCache = []) {
        if (array_key_exists($nodeId, $rootNodeCache)) {
            return $rootNodeCache[$nodeId];
        }
        if (!isset($nodeMap[$nodeId])) return null;

        $visited = [];
        $path = [];
        $currentId = $nodeId;
        $rootId = null;
        while (isset($nodeMap[$currentId])) {
            if (array_key_exists($currentId, $rootNodeCache)) {
                $rootId = $rootNodeCache[$currentId];
                break;
            }
            if (isset($visited[$currentId])) {
                break;
            }

            $visited[$currentId] = true;
            $path[] = $currentId;
            if ((int) $nodeMap[$currentId]['pid'] === 0) {
                $rootId = (int) $nodeMap[$currentId]['id'];
                break;
            }
            $currentId = (int) $nodeMap[$currentId]['pid'];
        }

        foreach ($path as $pathId) {
            $rootNodeCache[$pathId] = $rootId;
        }
        return $rootId;
    }

    public function findById($id = null, array $field = array("*"))
    {
        $where = $result = array();
        if ($id){
            $result = parent::findById($id);
            $where[] = ["id", "<>", $id];
        }
        $routers = menuTree(request("user"), $where);
        array_unshift($routers, [
            "id"=> 0,
            "name"=> "主类目",
            "children"=> array()
        ]);

        return array(
            "data"=> $result,
            "routers"=> $routers,
        );
    }
    protected function commonInput($input){
        $type = (int) ($input["type"] ?? 0);
        if ($type === 2){
            $first_path = substr(trim($input['path'] ?? ''), 0, 1);
            if($first_path != '/'){
                $input['path'] = '/' . ($input['path'] ?? '');
            }
        }

        $input['component'] = ltrim($input['component'] ?? '', "/");
        if (isset($input['perms'])) {
            $input['perms'] = trim($input['perms']);
        }

        if ($type === 1){
            $input['component'] = "#";
        }
        return $input;
    }

    /**
     * @throws GlobalException
     */
    public function create(array $params)
    {
        $input = $this->commonInput($params);
        $this->validateParent(null, $input['pid'] ?? 0);
        $this->assertPermissionUnique($input['perms'] ?? null);

        $result = DB::transaction(function () use ($input) {
            $menu = parent::create($input);
            $this->syncChildButtons($input, $menu->id);
            return $menu;
        });

        PermissionCacheService::invalidateAll();
        return $result;
    }

    /**
     * @throws GlobalException
     */
    public function update(array $params){
        $input = $this->commonInput($params);
        if (empty($input['id'])) {
            throw new GlobalException("菜单ID不能为空");
        }

        $menu = $this->model->newQuery()->find($input['id']);
        if (!$menu) {
            throw new GlobalException("菜单不存在");
        }

        $this->validateParent($menu->id, $input['pid'] ?? $menu->pid);
        $this->assertPermissionUnique($input['perms'] ?? null, $menu->id);

        $result = DB::transaction(function () use ($input, $menu) {
            $result = parent::update($input);
            $this->syncChildButtons($input, $menu->id, $menu->perms);
            return $result;
        });

        PermissionCacheService::invalidateAll();
        return $result;
    }

    protected function syncChildButtons(array $input, $pid, $oldPerms = null): void
    {
        if (!$pid) {
            return;
        }

        $definitions = [
            'create' => '添加',
            'update' => '保存',
            'delete' => '删除',
            'status' => '状态',
            'edit' => '编辑',
        ];
        $newPerms = $input['perms'] ?? '';
        $knownPerms = [];
        foreach (array_keys($definitions) as $suffix) {
            if ($oldPerms) $knownPerms[] = $oldPerms . ':' . $suffix;
            if ($newPerms) $knownPerms[] = $newPerms . ':' . $suffix;
        }
        $knownPerms = array_values(array_unique($knownPerms));

        $existing = empty($knownPerms)
            ? collect()
            : $this->model->newQuery()
                ->where('pid', $pid)
                ->where('type', 3)
                ->whereIn('perms', $knownPerms)
                ->get();

        $supportsButtons = (int) ($input['type'] ?? 0) === 2 && !empty($newPerms);
        $requested = (int) ($input['child_button'] ?? 0) === 1;
        $permissionChanged = $oldPerms !== null && $oldPerms !== $newPerms;
        $shouldSync = $requested || ($permissionChanged && $existing->isNotEmpty());

        // The form resets child_button to 0 on every edit. In that case it means
        // "do not add buttons this time", so existing buttons must be preserved.
        if ($supportsButtons && !$shouldSync) {
            return;
        }

        $enabled = $supportsButtons && $shouldSync;

        $keptIds = [];
        if ($enabled) {
            $generatedPermissions = [];
            foreach (array_keys($definitions) as $suffix) {
                $generatedPermissions[] = $newPerms . ':' . $suffix;
            }
            $duplicateQuery = $this->model->newQuery()->whereIn('perms', $generatedPermissions);
            $existingIds = $existing->pluck('id')->all();
            if (!empty($existingIds)) {
                $duplicateQuery->whereNotIn('id', $existingIds);
            }
            if ($duplicateQuery->exists()) {
                throw new GlobalException("自动生成的按钮权限标识已存在");
            }

            foreach ($definitions as $suffix => $title) {
                $newPermission = $newPerms . ':' . $suffix;
                $oldPermission = $oldPerms ? $oldPerms . ':' . $suffix : null;
                $child = $existing->first(function ($item) use ($newPermission) {
                    return $item->perms === $newPermission;
                });
                if (!$child && $oldPermission) {
                    $child = $existing->first(function ($item) use ($oldPermission) {
                        return $item->perms === $oldPermission;
                    });
                }

                if ($child) {
                    $child->update([
                        'title' => $title,
                        'perms' => $newPermission,
                        'status' => 1,
                        'hidden' => 0,
                    ]);
                } else {
                    $child = Menu::create([
                        'pid' => $pid,
                        'title' => $title,
                        'perms' => $newPermission,
                        'status' => 1,
                        'type' => 3,
                        'hidden' => 0,
                    ]);
                }
                $keptIds[] = $child->id;
            }
        }

        $deleteIds = $existing->pluck('id')->diff($keptIds)->values()->all();
        if (!empty($deleteIds)) {
            DB::table('role_menu')->whereIn('menu_id', $deleteIds)->delete();
            $this->model->newQuery()->whereIn('id', $deleteIds)->delete();
        }
    }

    public function delete($ids){
        $ids = $this->children($ids);
        if (empty($ids)) {
            return;
        }

        DB::transaction(function () use ($ids) {
            DB::table('role_menu')->whereIn('menu_id', $ids)->delete();
            $this->model->newQuery()->whereIn('id', $ids)->delete();
        });

        PermissionCacheService::invalidateAll();
    }

    protected function children($ids){
        if (!is_array($ids)){
            $ids = explode(',', (string) $ids);
        }

        $queue = array_values(array_unique(array_map('intval', $ids)));
        $allIds = [];
        $childrenByParent = [];
        foreach ($this->model->newQuery()->get(['id', 'pid']) as $menu) {
            $childrenByParent[(int) $menu->pid][] = (int) $menu->id;
        }

        for ($index = 0; $index < count($queue); $index++) {
            $id = $queue[$index];
            if ($id <= 0 || isset($allIds[$id])) {
                continue;
            }
            $allIds[$id] = true;
            foreach ($childrenByParent[$id] ?? [] as $childId) {
                if (!isset($allIds[$childId])) {
                    $queue[] = $childId;
                }
            }
        }

        return array_keys($allIds);
    }

    public function status($id, $status)
    {
        $result = parent::status($id, $status);
        PermissionCacheService::invalidateAll();
        return $result;
    }

    private function assertPermissionUnique($perms, $exceptId = null): void
    {
        if (!$perms) {
            return;
        }

        $query = $this->model->newQuery()->where('perms', $perms);
        if ($exceptId) {
            $query->where('id', '<>', $exceptId);
        }
        if ($query->exists()) {
            throw new GlobalException("该权限标识已存在");
        }
    }

    private function validateParent($menuId, $parentId): void
    {
        $parentId = (int) $parentId;
        if ($parentId === 0) {
            return;
        }

        $parentMap = $this->model->newQuery()->pluck('pid', 'id')->all();
        if (!array_key_exists($parentId, $parentMap)) {
            throw new GlobalException("父级菜单不存在");
        }

        $visited = [];
        $currentId = $parentId;
        while ($currentId !== 0) {
            if ($menuId !== null && (int) $menuId === $currentId) {
                throw new GlobalException("父级菜单不能是当前菜单或其子菜单");
            }
            if (isset($visited[$currentId])) {
                throw new GlobalException("菜单层级存在循环关系");
            }
            $visited[$currentId] = true;
            if (!array_key_exists($currentId, $parentMap)) {
                throw new GlobalException("菜单层级存在无效父级");
            }
            $currentId = (int) $parentMap[$currentId];
        }
    }
}
