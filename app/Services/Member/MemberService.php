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

namespace App\Services\Member;

use App\ElmForm\VkAddressPicker;
use App\ElmForm\VkPicturePreview;
use App\ElmForm\VkSelectMember;
use App\Events\MemberCommissionUpdated;
use App\Events\MemberMoneyUpdated;
use App\Events\MemberScoreUpdated;
use App\Exceptions\Exception;
use App\Exceptions\GlobalException;
use App\Jobs\MemberLevelExpiredJob;
use App\Models\Member\Member;
use App\Models\Member\MemberLevel;
use App\Models\Member\MemberFaceVerifyRecord;
use App\Models\Member\MemberRealname;
use App\Models\Member\MemberTag;
use App\Models\Member\MoneyLog;
use App\Models\Member\ScoreLog;
use App\Services\BaseService;
use App\Services\Finance\FinanceService;
use FormBuilder\Factory\Elm;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;


class MemberService extends BaseService
{
    protected $level;

    protected $moneyLog;
    protected $scoreLog;

    public function __construct(
        Member $member
        , MemberLevel $level
        , MoneyLog $moneyLog
        , ScoreLog $scoreLog
    )
    {
        $this->model = $member;
        $this->level = $level;

        $this->scoreLog = $scoreLog;
        $this->moneyLog = $moneyLog;
    }

    public function findById($id = null, array $field = array("*"))
    {
        $member = parent::findById($id, $field);
        if ($member) {
            $member->setAttribute('tags', MemberTag::query()
                ->where('member_id', $member->id)
                ->orderBy('id')
                ->pluck('name')
                ->all());
        }

        return $member;
    }

    protected function buildQuery(array $where = [], array $field = ['*'], string $order = "id")
    {
        $result = $this->model
            ->newQuery()
            ->where(function($query) use ($where){
                // 按照名称进行搜索
                if (!empty($where['keyword'])){
                    $keyword = '%' . trim($where['keyword']) . '%';
                    $query->where('nickname', 'LIKE', $keyword)
                        ->orwhere(function($query) use($keyword){
                            $query->where('realname', 'LIKE', $keyword);
                        })->orwhere(function($query) use($keyword){
                            $query->where('mobile', 'LIKE', $keyword);
                        })->orwhere(function($query) use($keyword){
                            $query->where('account', 'LIKE', $keyword);
                        })->orwhere(function($query) use($keyword){
                            $query->where('email', 'LIKE', $keyword);
                        });
                }
            })->where(function($query) use ($where){
                if (!empty($where['date'])){
                    $query->whereBetween('created_at', $where['date']);
                }
                if (!empty($where['status'])){
                    $query->where('status', $where['status']);
                }
                if (is_numeric($where['subscribe'])){
                    $query->where('subscribe', $where['subscribe']);
                }
                if (is_numeric($where['is_realname'])){
                    $query->where('is_realname', $where['is_realname']);
                }
                if (is_numeric($where['level_id'])) {
                    $query->where('level_id', $where['level_id']);
                }
            })->orderByDesc($order);
        return $result;
    }

    public function buildForm($id = null): array
    {
        $data = parent::findById($id) ?? new \stdClass();
        $isEdit = isset($data->id);
        $url = $isEdit
            ? safe_route('memberUpdate', ['id' => $id])
            : safe_route('memberCreate');
        $method = $isEdit ? 'PUT' : 'POST';

        $form = Elm::createForm($url);
        $form->setTitle($isEdit ? '编辑用户' : '新增用户');
        $form->setMethod($method);

        $rules = [
            (new VkPicturePreview('avatar', '头像'))
                ->setValue($data->avatar)
                ->setRequired('请上传头像'),
            Elm::input("nickname", "昵称", $data->nickname)->required("请填写昵称")->placeholder('请填写昵称'),
            Elm::input("realname", "真实姓名", $data->realname)->placeholder('请填写真实姓名'),
            Elm::input("email", "邮箱", $data->email)->placeholder('请填写邮箱'),
            Elm::input("mobile", "手机号", $data->mobile)->placeholder('请填写手机号'),
            (new VkAddressPicker('location', '用户地址'))
                ->setValue(isset($data->latitude, $data->longitude) ? [
                    'address' => (string) $data->address_info,
                    'latitude' => (float) $data->latitude,
                    'longitude' => (float) $data->longitude,
                ] : null)
                ->setRequired('请在地图中选择用户地址'),
            Elm::radio('is_realname', '实名认证：', $isEdit ? (int) $data->is_realname : 0)->options([
                ['value' => 1, 'label' => '已认证'],
                ['value' => 0, 'label' => '未认证'],
            ])->requiredNum(),
            Elm::radio(
                'face_verified',
                '人脸认证：',
                $isEdit && !empty($data->withdraw_face_verified_at) ? 1 : 0
            )->options([
                ['value' => 1, 'label' => '已通过'],
                ['value' => 0, 'label' => '未通过'],
            ])->requiredNum(),

            Elm::radio('sex', '性别：',  (int) $isEdit? $data->sex: 1)->options([
                ['value' => 0, 'label' => '保密'],
                ['value' => 1, 'label' => '男'],
                ['value' => 2, 'label' => '女'],
            ])->requiredNum(),
            Elm::radio('status', '状态：',  (int) $isEdit? $data->status: 1)->options([
                ['value' => 1, 'label' => '启用'],
                ['value' => 2, 'label' => '禁用'],
            ])->requiredNum(),
        ];
        $form->setRule($rules);
//        var_dump($form);die;
        return form_to_build($form);
    }

    /**
     * @throws GlobalException
     */
    public function create(array $input)
    {
        return parent::create($this->normalizeLocationInput($input));
    }

    /**
     * @throws GlobalException
     */
    public function update(array $input)
    {
        $member = $this->model->newQuery()->find($input['id']);
        if (!$member) {
            throw new GlobalException('用户不存在');
        }

        $input = $this->normalizeLocationInput($input);

        unset($input["score"]);
        unset($input["money"]);
        unset($input["password"]);
        $faceVerified = array_key_exists('face_verified', $input)
            ? (int) $input['face_verified']
            : null;
        unset($input['face_verified']);
        unset($input['face_verified_at']);
        unset($input['withdraw_face_verified_at']);

        $isRealname = array_key_exists('is_realname', $input)
            ? (int) $input['is_realname']
            : (int) $member->is_realname;
        if ($faceVerified === 1 && $isRealname !== 1) {
            throw new GlobalException('请先将实名认证设置为已认证');
        }
        if ($isRealname !== 1) {
            $input['withdraw_face_verified_at'] = null;
        } elseif ($faceVerified !== null) {
            $input['withdraw_face_verified_at'] = $faceVerified === 1
                ? ($member->withdraw_face_verified_at ?: now())
                : null;
        }
        if (!empty($input["mobile"])){
            if ($this->model->newQuery()->whereMobile($input["mobile"])
                ->where("id","<>", $input["id"])
                ->exists()){
                throw new GlobalException("该手机号已存在");
            }
        }


        DB::transaction(function () use ($input, $member, $isRealname, $faceVerified) {
            parent::update($input);
            if ($isRealname !== 1 || $faceVerified === 0) {
                MemberFaceVerifyRecord::query()
                    ->where('member_id', $member->id)
                    ->whereIn('scene', ['withdraw', 'alipay_bind'])
                    ->whereIn('status', [1, 2])
                    ->update(['status' => 4, 'fail_reason' => '后台取消人脸认证']);
            }
            if ($isRealname !== 1) {
                MemberRealname::query()
                    ->where('member_id', $member->id)
                    ->whereIn('status', [1, 2])
                    ->orderByDesc('id')
                    ->limit(1)
                    ->update([
                        'status' => 3,
                        'remark' => '后台取消实名认证',
                        'verify_message' => '后台取消实名认证',
                        'verified_at' => null,
                    ]);
            }
        });
        Cache::forget('member:' . $member->id);

        if ($isRealname !== 1 || $faceVerified !== null) {
            Cache::forget('face_verify:fail:' . $member->id);
            Cache::forget('face_verify:lock:' . $member->id);
            Cache::forget('face_verify:withdraw:fail:' . $member->id);
            Cache::forget('face_verify:withdraw:lock:' . $member->id);
        }
    }

    protected function normalizeLocationInput(array $input): array
    {
        if (!array_key_exists('location', $input)) {
            return $input;
        }

        $location = $input['location'];
        unset($input['location']);
        if (!is_array($location)) {
            throw new GlobalException('请在地图中选择地址');
        }

        $address = trim((string)($location['address'] ?? ''));
        $latitude = $location['latitude'] ?? null;
        $longitude = $location['longitude'] ?? null;
        if ($address === '' || !is_numeric($latitude) || !is_numeric($longitude)) {
            throw new GlobalException('地图地址或经纬度无效，请重新选择');
        }

        $latitude = (float)$latitude;
        $longitude = (float)$longitude;
        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            throw new GlobalException('地图经纬度超出有效范围');
        }

        $addressLength = function_exists('mb_strlen')
            ? mb_strlen($address, 'UTF-8')
            : strlen($address);
        if ($addressLength > 255) {
            throw new GlobalException('地图地址不能超过255个字');
        }

        $input['address_info'] = $address;
        $input['latitude'] = $latitude;
        $input['longitude'] = $longitude;
        return $input;
    }

    public function setMoney(array $input)
    {
        $data = parent::findById($input["id"]) ?? new \stdClass();
        if (request()->isMethod('put')) {
            if ($input["status"] == 2) {
                $action = 2;
                if ($input["data"] > $data->money)
                    $input["data"] = $data->money;
            }else{
                $action = 1;
                if ($input["status"] == 3 && $input["data"] < $data->money)
                    $action = 2;
            }
            $params = [
                "memberId"=> $input["id"],
                "money"=> abs($input["data"]),
                "action"=> $action, // 后台修改
                "memo"=> $input["memo"],
                "type"=> $input["status"],
            ];
            return event(new MemberMoneyUpdated($params));
        }else{
            $url = safe_route('memberSetMoney', ['id' => $input["id"]]);

            $form = Elm::createForm($url);
            $form->setTitle('用户当前余额：'. $data->money);
            $form->setMethod("PUT");

            $rules = [
                Elm::radio('status', '修改余额', 1)->options([
                    ['value' => 1, 'label' => '增加'],
                    ['value' => 2, 'label' => '减少'],
                    ['value' => 3, 'label' => '最终余额'],
                ]),
                Elm::number("data", "金额")->required("请填写金额")->placeholder('请填写金额'),
            ];
            $form->setRule($rules);
//        var_dump(form_to_build($form));die;
            return form_to_build($form);
        }

    }

    public function setScore(array $input)
    {
        $data = parent::findById($input["id"]) ?? new \stdClass();
        if (request()->isMethod('put')) {
            if ($input["status"] == 2) {
                $action = 2;
                if ($input["data"] > $data->score)
                    $input["data"] = $data->score;
            }else{
                $action = 1;
                if ($input["status"] == 3 && $input["data"] < $data->score)
                    $action = 2;
            }
            $params = [
                "memberId"=> $input["id"],
                "score"=> abs($input["data"]),
                "action"=> $action, // 后台修改
                "memo"=> $input["memo"],
                "type"=> $input["status"],
            ];
            return event(new MemberScoreUpdated($params));
        }else{
            $url = safe_route('memberSetScore', ['id' => $input["id"]]);

            $form = Elm::createForm($url);
            $form->setTitle('用户当前积分：'. $data->score);
            $form->setMethod("PUT");

            $rules = [
                Elm::radio('status', '修改积分', 1)->options([
                    ['value' => 1, 'label' => '增加'],
                    ['value' => 2, 'label' => '减少'],
                    ['value' => 3, 'label' => '最终积分'],
                ]),
                Elm::number("data", "积分")->required("请填写积分")->placeholder('请填写积分'),
            ];
            $form->setRule($rules);
//        var_dump(form_to_build($form));die;
            return form_to_build($form);
        }
    }

    public function setCommission(array $input)
    {
        $data = parent::findById($input["id"]) ?? new \stdClass();
        if (request()->isMethod('put')) {
            if ($input["status"] == 2) {
                $action = 2;
                if ($input["data"] > $data->commission)
                    $input["data"] = $data->commission;
            }else{
                $action = 1;
                if ($input["status"] == 3 && $input["data"] < $data->commission)
                    $action = 2;
            }
            $params = [
                "memberId"=> $input["id"],
                "money"=> abs($input["data"]),
                "memo"=> $input["memo"],
                "type"=> $input["status"],
                "reward_type"=> $action,
            ];
            return event(new MemberCommissionUpdated($params));
        }else{
            $url = safe_route('memberSetCommission', ['id' => $input["id"]]);

            $form = Elm::createForm($url);
            $form->setTitle('用户当前佣金：'. $data->commission);
            $form->setMethod("PUT");

            $rules = [
                Elm::radio('status', '修改佣金', 1)->options([
                    ['value' => 1, 'label' => '增加'],
                    ['value' => 2, 'label' => '减少'],
                    ['value' => 3, 'label' => '最终佣金'],
                ]),
                Elm::number("data", "佣金")->required("请填写佣金")->placeholder('请填写佣金'),
                Elm::textarea("memo", "备注")->placeholder('请填写备注'),
            ];
            $form->setRule($rules);
//        var_dump(form_to_build($form));die;
            return form_to_build($form);
        }
    }


    public function setPassword(array $input)
    {
        if (request()->isMethod('put')) {

            $confirmPassword = $input["confirmPassword"];
            $password = $input["password"];
            if ($confirmPassword != $password)
                throw new GlobalException("两次输入密码不一致");
            $array = array(
                "password" => \Hash::make($input["password"]),
                "id" => $input["id"],
            );
            return parent::update($array);
        }else{
            $url = safe_route('memberSetPassword', ['id' => $input["id"]]);

            $form = Elm::createForm($url);
            $form->setTitle('修改用户密码');
            $form->setMethod("PUT");

            $rules = [
                Elm::password("password", "新密码")
                    ->showPassword(true)
                    ->required("请填写新密码")->placeholder('请填写新密码'),
                Elm::password("confirmPassword", "重复新密码")
                    ->showPassword(true)
                    ->required("请填写重复新密码")
                    ->placeholder('请填写重复新密码')
            ];
            $form->setRule($rules);
//        var_dump(form_to_build($form));die;
            return form_to_build($form);
        }
    }

    public function setLevel(array $input)
    {
        if (request()->isMethod('put')) {
            if (!empty($input["level_id"])){
                // 如果有会员过期时间 打开下面注释
//            $delay = Carbon::parse($input["level_expired_at"])->diffInSeconds(now());
//            if ($delay > 0) {
//                MemberLevelExpiredJob::dispatch($input["id"])->delay($delay);
//            } else {
//                MemberLevelExpiredJob::dispatch($input["id"]);
//            }
            }
            return parent::update($input);
        }else{
            $data = parent::findById($input["id"]) ?? new \stdClass();
            $url = safe_route('memberSetLevel', ['id' => $input["id"]]);

            $form = Elm::createForm($url);
            $form->setTitle('修改用户等级');
            $form->setMethod("PUT");

            $rules = [
                Elm::select("level_id", "用户等级", (int) $data->level_id)
                    ->options(function () use ($data) {
                        return app()->make(MemberLevelService::class)->selectList()->map(function ($item){
                            $item->label = $item->name;
                            $item->value = $item->id;
                            return $item;
                        })->toArray();
                    })
                    ->validate([
                        [
                            "message"=> "请选择等级",
                            "required"=> true,
                            "trigger"=> "change",
                            "type"=> "number",
                        ]
                    ])->placeholder('请选择等级'),
            ];
            $form->setRule($rules);
//        var_dump(form_to_build($form));die;
            return form_to_build($form);
        }

    }

    public function setAgent(array $input)
    {

        if (request()->isMethod('put')) {
            $parent_id = $input["parent_id"];
            if ($parent_id == $input["id"]){
                throw new GlobalException("当前用户不可和选择用户一样");
            }
            $parentId = $this->model->newQuery()->where("id", $parent_id)->value("parent_id");
            if ($parentId == $input["id"]){
                throw new GlobalException("所选用户的上级用户为当前用户");
            }
            return parent::update(array(
                "id" => $input["id"],
                "parent_id" => $input["parent_id"],
            ));
        }else{
            $data = parent::findById($input["id"]) ?? new \stdClass();
            $url = safe_route('memberSetAgent', ['id' => $input["id"]]);

            $form = Elm::createForm($url);
            $form->setTitle('修改上级推广人');
            $form->setMethod("PUT");

            $rules = [
                (new VkSelectMember('parent_id', '上级推广人'))
                    ->setValue($data->parent_id),
            ];
            $form->setRule($rules);
//        var_dump(form_to_build($form));die;
            return form_to_build($form);
        }

    }

    /**
     * 资金流水
     * @param array $input
     * @return array
     * @throws BindingResolutionException
     */
    public function moneyLog(array $input): array
    {
        $member = request("member");
        return app()->make(FinanceService::class)->moneyLog(array(
            "member_id"=> $member->id
        ));
    }

    /**
     * 积分流水
     * @param array $input
     * @return array
     * @throws BindingResolutionException
     */
    public function scoreLog(array $input): array
    {
        $member = request("member");
        return app()->make(FinanceService::class)->scoreLog(array(
            "member_id"=> $member->id
        ));
    }

    /**
     * 关系图
     * @param int $memberId
     * @return Member|Member[]|Builder|Builder[]|Collection|Model|null
     */
    public function relationGraph(int $memberId)
    {
        return $this->model->newQuery()->with(["relationGraph", "level"=> function ($query) {
            $query->select("id", "name");
        }])->find($memberId);
    }

}
