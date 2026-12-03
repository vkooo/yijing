<?php

namespace App\Services\System\Auth;

use App\ElmForm\VkPicturePreview;
use App\Exceptions\GlobalException;
use App\Models\Auth\User;
use App\Models\Auth\UserRole;
use App\Services\Attachment\AttachmentService;
use App\Services\BaseService;
use FormBuilder\Factory\Elm;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class SystemUserService extends BaseService
{
    private $userRole;

    public function __construct(User $user, UserRole $userRole)
    {
        $this->model = $user;
        $this->userRole = $userRole;
    }

    protected function buildQuery(array $where = [], array $field = ['id','account','status', "created_at", 'create_id'], string $order = 'id')
    {
        return $this->model
            ->newQuery()
            ->select()
            ->where(function($query) use ($where){
                // 按照名称进行搜索
                if (!empty($where['account'])){
                    $query->where('account', 'LIKE', '%' . trim($where['account']) . '%');
                }
                if (!empty($where['status'])){
                    $query->where('status', $where['status']);
                }
                if (!empty($where['date'])){
                    $query->whereBetween('created_at', $where['date']);
                }
            })
            ->where(function($query) use ($where){
                if (!checkSuper()){
                    $query->where('create_id', $where["user"]->id)
                        ->orWhere('id', $where["user"]->id);
                }
            })
            ->with('role')
            ->orderByDesc($order);
    }

    public function lists(array $where = []): array
    {
        $result = parent::lists($where);
        $list = $result["list"]->each(function ($item){
            $role = '';
            foreach ($item->role as $r){
                $role .= $r->name . ' | ';
            }
            $item->role_text = trim($role,' |');
            if ($item->id == 1){
                $item->hidden = true;
            }
            return $item;
        });
        return array("total"=> $result["total"], "list"=> $list);
    }

    public function findById($id = null, array $field = array("*"))
    {
        if ($id){
            $data = $this->model->newQuery()->with(['role'=>function($query){
                $query->where('status', 1);
            }])->find($id)->toArray();
            $data->password = null;
            return $data;
        }
        return new \stdClass();
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('userUpdate', ['id' => $id])
            : safe_route('userCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑账户' : '新增账户');
        $form->setMethod($method);
        $role_ids = [];
        $pass = Elm::password("password", "登录密码", $isEdit? "": $data->password)->placeholder('请填写登录密码');
        if ($isEdit){
            $role_ids = app(SystemRoleService::class)->buildQuery()->pluck("id")->toArray();
        }else{
            $pass->required("请填写登录密码");
        }

        $rules = [
            (new VkPicturePreview('avatar', '头像'))
                ->setValue($data->avatar)
                ->setRequired('请上传头像'),
            Elm::input("account", "登录账号", $data->account)->required("请填写登录账号")->placeholder('请填写登录账号'),
            $pass,
            Elm::input("nickname", "用户昵称", $data->nickname)->required("请填写用户昵称")->placeholder('请填写用户昵称'),
            Elm::input("mobile", "手机号", $data->mobile)->type("number")->placeholder('请填写用户昵称'),
            Elm::input("email", "邮箱", $data->email)->placeholder('请填写邮箱'),
            Elm::selectMultiple("role", "角色", $role_ids ?? [])->options(function () use ($data) {
                $roles = getRoles(request("user")->id);
                $roles = array_values(array_filter($roles, function ($role) {
                    return $role['id'] != 1;
                }));

                foreach ($roles as &$role){
                    $role["label"] = $role["name"];
                    $role["value"] = $role["id"];
                }
                return $roles;
            })->required("请选择角色")->placeholder('请选择角色'),
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
            Elm::textarea("desc", "备注", $data->desc)->placeholder('请填写备注'),

        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }

    public function status($id, $status)
    {
        isSuper(["id"=> $id]);
        $result = $this->model->vkStatus($id, $status);
        PermissionCacheService::forgetUser($id);
        return $result;
    }

    public function updateInfo(array $input)
    {
        $this->model->newQuery()->where("id", request("user")->id)->update($input);
    }

    public function uploadAvatar($file)
    {
        $attachment = app(AttachmentService::class)->upload($file);
        $this->updateInfo([
            "avatar"=> $attachment->full_url
        ]);
        return $attachment->full_url;
    }


    public function update(array $params)
    {
        DB::beginTransaction();
        try {
            isSuper($params);
            $role = $params['role'] ?? [];
            $this->userRole->saveRole($params['id'], $role);
            $user = $this->model
                ->newQuery()
                ->where("id", "<>", $params["id"])
                ->where("account", $params["account"])->first();
            if ($user) throw new GlobalException("账号已存在，不可重复添加");
            if(!empty($params['password'])){
                $params['password'] = Hash::make($params['password']);
            }else{
                unset($params['password']);
            }

            $this->model->newQuery()->where("id", $params["id"])->update($this->model->setFilterFields($params));
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }

        PermissionCacheService::forgetUser($params['id']);
    }
    public function create(array $params)
    {
        DB::beginTransaction();
        try {
            $params['password'] = Hash::make($params['password']);
            if($user = $this->model->vkCreate($params)){
                if (isset($params['role'])){
                    $this->userRole->saveRole($user->id, $params['role']);
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GlobalException($e->getMessage());
        }

    }
}
