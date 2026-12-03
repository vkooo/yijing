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

use App\Exceptions\GlobalException;
use App\Exceptions\SmsException;
use App\Models\Member\Member;
use App\Models\Member\MemberBankcard;
use App\Models\Member\MemberLevel;
use App\Models\Member\MemberLogins;
use App\Models\Member\MemberRealname;
use App\Models\Member\MemberThird;
use App\Services\BaseService;
use App\Utils\SmsUtil;
use App\Utils\AliyunOfficialRealnameThreeFactorUtil;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Psr\SimpleCache\InvalidArgumentException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService extends BaseService{

    private $memberThird;
    private $memberLevel;
    private $memberRealname;
    private $smsUtil;

    /**
     * 密码登录错误锁定分钟
     * @var int
     */
    protected $lockMinute = 30;

    /**
     * 密码登录错误锁定次数
     * @var int
     */
    protected $lockFail = 4;




    public function __construct(
        MemberThird $memberThird,
        MemberRealname $memberRealname,
        Member $member,
        MemberLevel $memberLevel,
        SmsUtil $smsUtil
    )
    {
        $this->memberThird = $memberThird;
        $this->memberRealname = $memberRealname;
        $this->memberLevel = $memberLevel;
        $this->model = $member;
        $this->smsUtil = $smsUtil;

    }

    public function info($member){
//        $member->province_name = getProvince($member->province_code);
//        $member->city_name = getCity($member->city_code);

        if ($member->status == 2){
            throw new GlobalException(__("massages.account.been_disabled"));
        }
        $member = $this->model->newQuery()->find($member->id);
        if ($member->level_id){
            $member->level = $this->memberLevel->select(["name", "level"])
                ->where("status", 1)->find($member->level_id);
        }
        $member->bankcard_count = MemberBankcard::whereMemberId($member->id)->count();
        Cache::put("member:" . $member->id, $member);
        return $member;
    }

    /**
     * @throws GlobalException
     */
    public function register($input){
//        $key = 'email_verification_code:' . $input["email"];
//        $code = Cache::get($key);
//        if ($code != $input["code"]){
//            throw new GlobalException("邮箱验证码验证失败");
//        }
//        Cache::delete($key);

        $member = $this->model->vkCreate($input);

        return $this->memberToken($member);
    }

    /**
     * 获取手机验证码
     * @throws InvalidArgumentException
     * @throws SmsException
     */
    public function getSmsCode($mobile)
    {
        $param = array(
            "code"=> rand(100000, 999999),
        );
        $this->smsUtil->sendCode($mobile, "login", $param);
        return true;
        return $param;
    }

    /**
     * @throws GlobalException
     */
    public function wechatOfficialOauth($params){
        $result = app("wechat.official")->authorize($params);
        return $this->third($result);
    }

    /**
     * @throws GlobalException
     */
    public function wechatMiniOauth($params){
        $result = app("wechat.mini")->authorize($params);
        return $this->third($result);
    }

    /**
     * @throws GlobalException
     */
    public function wechatMiniMobileOauth($params){
        $result = app("wechat.mini")->getUserPhoneNumber($params);;
        return $this->third($result);
    }

    /**
     * @throws GlobalException
     */
    public function wechatAppOauth($params){
        $result = app("wechat.app")->authorize($params);
        return $this->third($result);
    }

    /**
     * @throws GlobalException
     */
    public function setProfile($input){
//        $address_code = $input["address_code"];
////        var_dump($address_code);die;
//        if ($address_code){
//            $input = array_merge($input, $address_code);
//        }
//        unset($input["address_code"]);
        $input["id"] = request("member")->id;
        $this->model->vkUpdate($input);
    }

    /**
     * @throws GlobalException|SmsException|InvalidArgumentException
     */
    public function setMobile($input){
        $newMobile = $input["newMobile"];

        if ($newMobile == request("member")->mobile){
            throw new GlobalException("更换的手机号不能与原手机号一致");
        }
        $this->smsUtil->check(
            $newMobile
            , $input["code"]
            , "modify_mobile"
        );
        $this->smsUtil->delete($newMobile, "modify_mobile");
        $member = $this->model->whereMobile($newMobile)->first();
        if ($member){
            throw new GlobalException("此手机号已绑定，请更换手机号");
        }

        $this->model->vkUpdate([
            "id"=> request("member")->id,
            "mobile"=> $newMobile
        ]);
    }

    /**
     * @throws GlobalException|SmsException|InvalidArgumentException
     */
    public function setPassword($input){
        $member = request("member");
        $template = "modify_password";
        $this->smsUtil->check(
            $member->mobile
            , $input["code"]
            , $template
        );
        $this->smsUtil->delete($member->mobile, $template);

        $input["id"] = request("member")->id;
        $this->model->vkUpdate([
            "id"=> $member->id,
            "password"=> Hash::make($input["password"]),
        ]);
    }


    /**
     * @throws GlobalException|SmsException
     */
    public function setPayPassword($input){
        $member = request("member");
        $template = "modify_pay_password";
        $this->smsUtil->check(
            $member->mobile
            , $input["code"]
            , $template
        );
        $this->smsUtil->delete($member->mobile, $template);

        $input["id"] = request("member")->id;
        $this->model->vkUpdate([
            "id"=> $member->id,
            "pay_password"=> Hash::make($input["password"]),
        ]);
    }

    public function getRealname(){
        $member = request("member");

        return $this->memberRealname
            ->where("member_id", $member->id)
            ->orderBy("id", "desc")
            ->first();
    }

    /**
     * @throws GlobalException|SmsException
     */
    public function setRealName($input){
        $member = request("member");
        if ($member->is_realname)
            throw new GlobalException("已经实名认证,请勿重复认证");

        $realname = $this->getRealname();
        if ($realname && $realname->status == 1)
            throw new GlobalException("正在审核中,请勿重复认证");

        $input["member_id"] = $member->id;
        $input['mobile'] = $member->mobile;

        if ((int) vk_config('realname_three_factor_enable') === 1) {
            if (empty($member->mobile)) {
                throw new GlobalException('请先绑定手机号再进行实名认证');
            }

            $result = app(AliyunOfficialRealnameThreeFactorUtil::class)->verify(
                $input['realname'],
                $input['idcard'],
                $member->mobile
            );
            if (empty($result['passed'])) {
                throw new GlobalException($result['message'] ?? '姓名、身份证号和手机号不一致');
            }

            DB::transaction(function () use ($input, $member, $result) {
                $input['status'] = 2;
                $input['remark'] = $result['message'] ?? '三要素认证通过';
                $this->memberRealname->vkCreate($input);
                $this->model->newQuery()->where('id', $member->id)->update([
                    'is_realname' => 1,
                    'realname' => $input['realname'],
                    'id_card' => $input['idcard'],
                ]);
            });
            return;
        }

        $input['status'] = 1;
        $this->memberRealname->vkCreate($input);
    }

    /**
     * @throws GlobalException|SmsException
     */
    public function setAliAccount($input){
        $member = $this->model->newQuery()->find(request('member')->id);
        if (!$member || (int) $member->is_realname !== 1 || empty($member->realname) || empty($member->id_card)) {
            throw new GlobalException('请先完成实名认证');
        }
        $faceService = app(MemberFaceVerifyService::class);
        if (!$faceService->hasPassed($member)) {
            throw new GlobalException('请先完成人脸识别验证');
        }
        $this->model->newQuery()->where("id", $member->id)->update([
            "ali_name"=> $member->realname,
            "ali_account"=> $input["ali_account"],
        ]);
        Cache::forget('member:' . $member->id);
    }

    /**
     * @throws GlobalException
     * @throws \Exception
     */
    public function third($result){
        $member_third = $this->memberThird
            ->newQuery()
            ->whereOpenid($result["openid"])
            ->wherePlatform($result["platform"])
            ->with(["member"])
            ->first();
        // 如果第三方登录成功
        if ($member_third->member){
            $member = $member_third->member;
        }else{
            DB::beginTransaction();
            try {
                $member = $this->model->newQuery()->create([
                    "avatar"=> $result["avatar"],
                    "nickname"=> $result["nickname"],
                    "platform"=> $result["platform"],
                ]);
                $member_id = $member->id;
                $result["member_id"] = $member_id;
                if ($member_third){
                    $this->memberThird
                        ->newQuery()
                        ->where('openid', $result["openid"])
                        ->update([
                            "member_id" => $member_id
                        ]);
                }else{
                    $this->memberThird->newQuery()->create($result);
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                throw new GlobalException($e->getMessage());
            }
        }
        return $this->memberToken($member);
    }

    protected function memberToken($member){
//        JWTAuth::claims(array(
//            "login_token"=> $uuid,
//        ))->fromUser($member);
        $token = JWTAuth::fromUser($member);
        $member->token = $token;

        MemberLogins::create([
            "member_id" => $member->id,
            "ip"        => get_client_ip(),
            "ua"        => request()->header("User-Agent"),
        ]);

        return $member;
    }

    /**
     * @throws GlobalException
     */
    public function login($input)
    {
        $account = $input["account"];
        $password = $input["password"];
//        validMobile($account)? "mobile":;

        $failKey = "login:fail:$account";
        $lockKey = "login:lock:$account";

        // 检查是否被锁定
        if (\Cache::has($lockKey)) {
            $remain = \Cache::get($lockKey) - time();
            if ($remain > 0) {
                throw new GlobalException("账号已被锁定，请 " .ceil($remain / 60). " 分钟后再试");
            }
        }

        $member = $this->model->newQuery()->where(function ($query) use ($account, $password) {
            if (validMobile($account)){
                 $query->whereMobile($account);
            }else if (validEmail($account)){
                $query->whereEmail($account);
            }else {
                $query->where("account", $account);
            }
        })->first();
        if (!$member){
            throw new GlobalException("账号或密码有误");
        }
        $check = Hash::check($password, $member->password);
        if (!$check){
            $fails = Cache::increment($failKey);
            if ($fails == 1) {
                \Cache::put($failKey, 1, $this->lockMinute * 60);
            }
            $remaining = $this->lockFail - $fails;
            if ($remaining <= 0) {
                // 锁定账号
                \Cache::put($lockKey, time() + $this->lockMinute * 60, $this->lockMinute * 60);
                \Cache::forget($failKey);
                throw new GlobalException("错误次数过多，账号已锁定 {$this->lockMinute} 分钟");
            }
            throw new GlobalException("密码错误，您还有 {$remaining} 次机会");
        }
        $member = $this->info($member);

        \Cache::forget($failKey);
        \Cache::forget($lockKey);
        return $this->memberToken($member);
    }

    /**
     * @throws SmsException
     */
    public function loginBySms($input)
    {
        $template = "login";
        $mobile = $input["mobile"];
//        $this->smsUtil->check(
//            $mobile
//            , $input["code"]
//            , $template
//        );
//        $this->smsUtil->delete($mobile, $template);
        $member = $this->model->newQuery()->whereMobile($mobile)->first();
        if (!$member){
            $member = $this->model->newQuery()->create([
                "mobile" => $mobile,
            ]);
        }

        $member = $this->info($member);
        return $this->memberToken($member);
    }

    /**
     * @throws InvalidArgumentException
     */
    public function logout()
    {
        Cache::delete("member:" . request("member")->id);

        JWTAuth::invalidate(request()->header("AuthToken"));
    }
}
