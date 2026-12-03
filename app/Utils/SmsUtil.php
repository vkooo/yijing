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

namespace App\Utils;

use App;
use App\Exceptions\SmsException;
use App\Models\Common\Sms;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Psr\SimpleCache\InvalidArgumentException;

Class SmsUtil{
    private $sms;

    /**
     * 短信类型
     * @var string
     */
    private $config;

    /**
     * 验证码有效时长 (分钟)
     * @var int
     */
    protected $expire = 5;

    /**
     * 当天最大发送次数
     * @var int
     */
    private $maxTheDayNum = 10;

    /**
     * ip最大发几次
     * @var int
     */
    private $maxIpNum = 10;


    /**
     * 最大验证尝试次数
     * @var int
     */
    private $maxAttempts = 5;

    /**
     * 超过最大验证尝试次数，锁定分钟
     * @var int
     */
    private $lockMinute = 30;

    /**
     * 每 60 秒只能获取一次。
     * @var int
     */
    private $cooldownSeconds = 60;


    public function __construct(Sms $sms)
    {
        $this->sms = $sms;

        $this->config = config("sms.basic");

        $this->maxTheDayNum = $this->config["maxTheDayNum"] ?? $this->maxTheDayNum;
        $this->maxIpNum = $this->config["maxIpNum"] ?? $this->maxIpNum;
        $this->expire = $this->config["expire"] ?? $this->expire;
        $this->maxAttempts = $this->config["maxAttempts"] ?? $this->maxAttempts;
        $this->lockMinute = $this->config["lockMinute"] ?? $this->lockMinute;
    }

    /**
     * 获取短信厂商
     * aliyun 阿里云
     * tencent 腾讯云
     * feige 飞鸽
     * @return mixed|string
     */
    public function getType()
    {
        return $this->config["type"] ?? "";
    }

    /**
     * 检查是否被锁定
     * @param $lockKey
     * @return void
     * @throws SmsException
     */
    protected function is_lock($lockKey)
    {
        // 检查是否被锁定
        if (Cache::has($lockKey)) {
            $remaining = Cache::get($lockKey) - time();
            if ($remaining > 0) {
                throw new SmsException("验证操作频繁，请 " .ceil($remaining / 60). " 分钟后再试");
            }
        }
    }

    /**
     * 发送验证码
     *
     * @param int $mobile 手机号
     * @param string $template 模版名称
     * @param array $param 参数
     * @throws SmsException|InvalidArgumentException
     * @throws \Exception
     */
    public function sendCode(int $mobile, string $template, array $param = array()){
        $lockKey = "sms:lock:{$template}:{$mobile}";
        $key = "sms:{$template}:{$mobile}";

        if (!$mobile || !validMobile($mobile)) {
            throw new SmsException("手机号不正确");
        }

        if (!$this->getType()){
            throw new SmsException("请前往后台进行短信配置");
        }

        self::is_lock($lockKey);

        if (Cache::has($key)){
            throw new SmsException("请勿频繁请求验证码，稍后再试");
        }

        $variables = $this->getTemplateVariables($template);
        $codeParamKey = $this->getCodeParamKey($variables, $param);
        if ($codeParamKey !== "code" && array_key_exists("code", $param) && !array_key_exists($codeParamKey, $param)) {
            $param[$codeParamKey] = $param["code"];
            unset($param["code"]);
        }
        if (!isset($param[$codeParamKey])) {
            $param[$codeParamKey] = rand(100000, 999999);
        }
        $param = $this->fillCodeExpireParam($template, $param);
        $code = $param[$codeParamKey];

        $ip = get_client_ip();


        // 当前手机号今天发布的条数
        $count = $this->sms->where("mobile", $mobile)
            ->whereDate('created_at', Carbon::today())
            ->count();
        // 一天只能发送 maxTheDayNum 条
        if ($count > $this->maxTheDayNum){
            throw new SmsException("此手机号今日发送次数已用尽");
        }

        // 同一ip今天发布的条数
        $ipCount = $this->sms->where("ip", $ip)
            ->whereDate('created_at', Carbon::today())
            ->count();
        // 一天只能发送 maxIpNum 条
        if ($ipCount > $this->maxIpNum){
            throw new SmsException("此IP今日发送次数已用尽");
        }

        $params = array(
            "mobile"=> $mobile,
            "template"=> $template,
            "param"=> $param,
        );

        DB::beginTransaction();
        try {
            app(ucfirst($this->getType()) . "Sms")->sendSms($params);
            Cache::put($key, $code, now()->addMinutes($this->expire));

            // 重置尝试次数
            $attemptsKey = "sms:attempts:{$template}:" . $mobile;
            Cache::put($attemptsKey, 0, now()->addMinutes($this->expire));

            $this->sms->create([
                "ip"=> $ip,
                "template"=> $template,
                "mobile"=> $mobile,
                "param"=> json_encode($param),
            ]);
            DB::commit();
        }catch (SmsException|\Exception $exception){
            Cache::delete($key);
            DB::rollBack();
            throw new SmsException($exception->getMessage());
        }
    }

    protected function fillCodeExpireParam(string $template, array $param): array
    {
        $variables = $this->getTemplateVariables($template);
        foreach (["time", "minute", "minutes", "expire", "valid_time"] as $key) {
            if (in_array($key, $variables, true) && !array_key_exists($key, $param)) {
                $param[$key] = $this->expire;
            }
        }
        if ($this->isPositionVariables($variables) && count($variables) > 1 && count($param) < count($variables)) {
            $param["minute"] = $this->expire;
        }
        return $param;
    }

    protected function getCodeParamKey(array $variables, array $param): string
    {
        if (in_array("code", $variables, true)) {
            return "code";
        }
        if ($this->isPositionVariables($variables)) {
            return "code";
        }
        foreach ($variables as $key) {
            if (!$this->isExpireVariable($key)) {
                return $key;
            }
        }
        if (array_key_exists("code", $param)) {
            return "code";
        }
        return "code";
    }

    protected function isExpireVariable(string $key): bool
    {
        return in_array($key, ["time", "minute", "minutes", "expire", "valid_time"], true);
    }

    protected function getTemplateVariables(string $template): array
    {
        $config = config("sms." . $this->getType());
        $templates = $config["template"] ?? [];
        foreach ($templates as $item) {
            if (($item["key"] ?? "") !== $template) {
                continue;
            }
            return $this->parseTemplateVariables($item["variables"] ?? $item["params"] ?? []);
        }
        return [];
    }

    protected function parseTemplateVariables($variables): array
    {
        if (is_array($variables)) {
            return array_values(array_filter(array_map("trim", $variables)));
        }
        return array_values(array_filter(array_map("trim", preg_split("/[,，\\s]+/", (string) $variables))));
    }

    protected function isPositionVariables(array $variables): bool
    {
        return !empty($variables) && count(array_filter($variables, function ($item) {
            return preg_match("/^\\d+$/", (string) $item);
        })) === count($variables);
    }

    /**
     * 发送短信通知
     *
     * @param int $mobile 手机号
     * @param string $template 模版名称
     * @param array $param   参数
     * @throws SmsException|InvalidArgumentException
     */
    public function sendNotice(int $mobile, string $template, array $param = array()){

        if (!$this->getType()){
            throw new SmsException("请前往后台进行短信配置");
        }

        $key = "sms:{$template}:" . $mobile;
        $ip = get_client_ip();

        if (!$mobile || !validMobile($mobile)) {
            throw new SmsException("手机号不正确");
        }

        $params = array(
            "mobile"=> $mobile,
            "template"=> $template,
        );

        if ($param){
            $params["param"] = $param;
        }

        DB::beginTransaction();
        try {
            app(ucfirst($this->getType()) . "Sms")->sendSms($params);
            $this->sms->create([
                "ip"=> $ip,
                "template"=> $template,
                "mobile"=> $mobile,
                "param"=> json_encode($param),
            ]);
            DB::commit();
        }catch (SmsException|\Exception $exception){
            Cache::delete($key);
            DB::rollBack();
            throw new SmsException($exception->getMessage());
        }
    }

    /**
     * 校验验证码（通过后不会删除验证码缓存，需在业务收尾处自行调用 delete）
     *
     * @param int $mobile 手机号
     * @param string $code 验证码
     * @param string $template 模版名称
     * @throws SmsException|InvalidArgumentException
     */
    public function check(int $mobile, string $code, string $template = "default"){
        $key = "sms:{$template}:{$mobile}";
        $attemptsKey = "sms:attempts:{$template}:{$mobile}";
        $lockKey = "sms:lock:{$template}:{$mobile}";

        // 检查是否被锁定
        self::is_lock($lockKey);

        // 无缓存：过期、已使用、模版不一致或未发码等
        if (!Cache::has($key)) {
            throw new SmsException("短信验证码不存在或已失效，请重新获取");
        }

        // 检查尝试次数
        $attempts = Cache::get($attemptsKey, 0);
        $cacheCode = Cache::get($key);

        if ($attempts >= $this->maxAttempts) {
            $this->delete($mobile, $template);
            throw new SmsException("短信验证码验证次数已达上限，请重新获取");
        }

        // 验证验证码（hash_equals 防时序攻击，类型统一为字符串）
        if (!hash_equals((string) $cacheCode, (string) $code)) {
            // 记录失败次数
            $attempts++;
            Cache::put($attemptsKey, $attempts, now()->addMinutes($this->expire));
            $remaining = $this->maxAttempts - $attempts;
            // 超过最大次数，锁定
            if ($attempts >= $this->maxAttempts) {
                $lockSeconds = $this->lockMinute * 60;
                Cache::put($lockKey, time() + $lockSeconds, now()->addSeconds($lockSeconds));
                $this->delete($mobile, $template);
                throw new SmsException("短信验证码错误次数过多，{$this->lockMinute} 分钟内请稍后再试");
            }
            throw new SmsException("短信验证码错误，还可尝试 {$remaining} 次");
        }
        // 验证成功：只清尝试次数与验证流程锁定；验证码缓存不在这里删，由业务在确认流程结束后调用 delete()
        Cache::delete($attemptsKey);
        Cache::forget($lockKey);
    }

    /**
     * 清空指定手机号验证码
     *
     * @param int $mobile 手机号
     * @param string $template 模版名称
     * @throws SmsException
     */
    public function delete(int $mobile, string $template = 'default')
    {
        $key = "sms:{$template}:" . $mobile;
        $attemptsKey = "sms:attempts:{$template}:" . $mobile;
        try {
            Cache::delete($key);
            Cache::delete($attemptsKey);
        }catch (InvalidArgumentException $exception){
            throw new SmsException($exception->getMessage());
        }
    }

}
