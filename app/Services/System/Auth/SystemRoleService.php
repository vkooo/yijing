<?php

namespace App\Services\System\Auth;

use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Models\Auth\Role;
use App\Models\Auth\RoleMenu;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;


class SystemRoleService extends BaseService
{
    protected $roleMenu;

    public function __construct(Role $role, RoleMenu $roleMenu)
    {
        $this->model = $role;
        $this->roleMenu = $roleMenu;
    }

    protected function buildQuery(array $where = [], array $field = ['*'], string $order = 'sort')
    {
        return $this->model
            ->newQuery()
            ->select($field)
            ->where(function($query) use ($where){
                // 按照名称进行搜索
                if (!empty($where['keyword'])){
                    $query->where('name', 'LIKE', '%' . trim($where['keyword']) . '%');
                }
                if (!empty($where['status'])){
                    $query->where('status', ($where['status']));
                }
                if (!empty($where['date'])){
                    $query->whereBetween('created_at', $where['date']);
                }
                if (!checkSuper()){
                    $query->where('create_id', request("user")->id);
                }
            });
    }

    public function create(array $params)
    {
        $role = DB::transaction(function () use ($params) {
            $role = parent::create($params);
            $this->roleMenu->saveMenu($role->id, $params["menu_ids"] ?? []);
            return $role;
        });

        PermissionCacheService::invalidateAll();
        return $role;
    }
    /**
     * @throws GlobalException
     */
    public function status($id, $status)
    {
        isSuper(["id"=> $id]);
        $result = $this->model->newQuery()->vkStatus($id, $status);
        PermissionCacheService::invalidateAll();
        return $result;
    }

    /**
     * @throws GlobalException
     */
    public function update(array $params)
    {
        isSuper($params);
        $result = DB::transaction(function () use ($params) {
            $result = parent::update($params);
            $this->roleMenu->saveMenu($params["id"], $params["menu_ids"] ?? []);
            return $result;
        });

        PermissionCacheService::invalidateAll();
        return $result;
    }

    public function delete($ids)
    {
        $ids = is_array($ids) ? $ids : explode(',', (string) $ids);
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (in_array(1, $ids, true)) {
            throw new GlobalException("不可删除超级管理员");
        }

        DB::transaction(function () use ($ids) {
            DB::table('role_menu')->whereIn('role_id', $ids)->delete();
            DB::table('user_role')->whereIn('role_id', $ids)->delete();
            DB::table('role_module')->whereIn('role_id', $ids)->delete();
            $this->model->newQuery()->whereIn('id', $ids)->delete();
        });

        PermissionCacheService::invalidateAll();
    }
    public function findById($id = null, array $field = array("*"))
    {
        $result["menu_ids"] = [];

        if ($id){
            $result["data"] = $this->model
                ->newQuery()
                ->where(function ($query) use ($id){
                    $query->where('id', $id);
                })
                ->with('menu')
                ->first();
            $result["data"]["menu_ids"] = $result["data"]->menu->pluck("id");
        }
        $result["menus"] = menuTree(request("user"));

        return $result;
    }
}
