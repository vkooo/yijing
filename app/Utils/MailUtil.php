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
use App\Exceptions\MailException;
use App\Models\Common\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Psr\SimpleCache\InvalidArgumentException;
use Illuminate\Support\Facades\Mail as FacadesMail;

Class MailUtil{
    private $mail;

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



    public function __construct(Mail $mail)
    {
        $this->mail = $mail;

        $this->config = vk_config([
            'mail_config_basic_expire',
            'mail_config_basic_max_day_num',
            'mail_config_basic_max_ip_num',
            'mail_config_basic_max_attempts',
            'mail_config_basic_lock_minutes',
        ]);
        $this->maxTheDayNum = (int) ($this->config['mail_config_basic_max_day_num'] ?: $this->maxTheDayNum);
        $this->maxIpNum = (int) ($this->config['mail_config_basic_max_ip_num'] ?: $this->maxIpNum);
        $this->expire = (int) ($this->config['mail_config_basic_expire'] ?: $this->expire);
        $this->maxAttempts = (int) ($this->config['mail_config_basic_max_attempts'] ?: $this->maxAttempts);
        $this->lockMinute = (int) ($this->config['mail_config_basic_lock_minutes'] ?: $this->lockMinute);
        self::configureMailer();
    }

    /** 将后台 SMTP 配置应用到 Laravel 邮件组件。 */
    public static function configureMailer(): void
    {
        $values = vk_config([
            'mail_config_smtp_driver',
            'mail_config_smtp_host',
            'mail_config_smtp_port',
            'mail_config_smtp_username',
            'mail_config_smtp_password',
            'mail_config_smtp_from_address',
            'mail_config_smtp_from_name',
            'mail_config_smtp_encryption',
        ]);
        $mapping = [
            'mail_config_smtp_driver' => 'mail.driver',
            'mail_config_smtp_host' => 'mail.host',
            'mail_config_smtp_port' => 'mail.port',
            'mail_config_smtp_username' => 'mail.username',
            'mail_config_smtp_password' => 'mail.password',
            'mail_config_smtp_from_address' => 'mail.from.address',
            'mail_config_smtp_from_name' => 'mail.from.name',
            'mail_config_smtp_encryption' => 'mail.encryption',
        ];

        foreach ($mapping as $key => $configKey) {
            $value = $values[$key] ?? null;
            if ($value !== null && $value !== '') {
                config([$configKey => $value === 'none' ? null : $value]);
            }
        }

        $encryption = strtolower((string) config('mail.encryption'));
        config([
            'mail.scheme' => $encryption === 'ssl' ? 'smtps' : 'smtp',
            'mail.auto_tls' => $encryption === 'tls',
            'mail.require_tls' => $encryption === 'tls',
        ]);
        FacadesMail::forgetMailers();
    }

    /**
     * 检查是否被锁定
     * @param $lockKey
     * @return void
     * @throws MailException
     */
    protected function is_lock($lockKey)
    {
        // 检查是否被锁定
        if (Cache::has($lockKey)) {
            $remaining = Cache::get($lockKey) - time();
            if ($remaining > 0) {
                $message = __('messages.operation.too_frequent', ['minutes' => ceil($remaining / 60)]);

                throw new MailException($message);
            }
        }
    }

    /**
     * 发送验证码
     *
     * @param string $mail
     * @param string $template 模版名称
     * @param array $param 参数
     * @throws InvalidArgumentException
     * @throws MailException
     */
    public function sendCode(string $mail, string $template, array $param = array()){
        $lockKey = "mail:lock:{$template}:{$mail}";
        $key = "mail:{$template}:{$mail}";

        if (!$mail || !validEmail($mail)) {
            throw new MailException(__('messages.email.invalid'));
        }

        self::is_lock($lockKey);

        if (Cache::has($key)){
            throw new MailException(__('messages.captcha.too_frequent'));
        }

        // 邮箱验证码
        if (!isset($param['code'])) {
            $param['code'] = rand(100000, 999999);
        }
        $code = $param["code"];

        $ip = get_client_ip();


        // 当前手机号今天发布的条数
        $count = $this->mail->where("mail", $mail)
            ->whereDate('created_at', Carbon::today())
            ->count();
        // 一天只能发送 maxTheDayNum 条
        if ($count > $this->maxTheDayNum){
            throw new MailException(__('messages.email.send_limit_reached'));
        }

        // 同一ip今天发布的条数
        $ipCount = $this->mail->where("ip", $ip)
            ->whereDate('created_at', Carbon::today())
            ->count();
        // 一天只能发送 maxIpNum 条
        if ($ipCount > $this->maxIpNum){
            throw new MailException(__("ip.send_limit_reached"));
        }

        DB::beginTransaction();
        try {

            FacadesMail::send("emails.{$template}", [
                'code' => $code,
                'expire' => $this->expire
            ], function ($message) use ($mail) {
                $message->to($mail)->subject('您的验证码');
            });

            Cache::put($key, $code, now()->addMinutes($this->expire));

            // 重置尝试次数
            $attemptsKey = "mail:attempts:{$template}:" . $mail;
            Cache::put($attemptsKey, 0, now()->addMinutes($this->expire));

            $this->mail->create([
                "ip"=> $ip,
                "template"=> $template,
                "mail"=> $mail,
                "param"=> json_encode($param),
            ]);
            DB::commit();
        }catch (MailException|\Exception $exception){
            Cache::delete($key);
            DB::rollBack();
            throw new MailException($exception->getMessage());
        }
    }

    /**
     * 发送短信通知
     *
     * @param string $mail 邮箱
     * @param string $template 模版名称
     * @param array $param   参数
     * @throws MailException|InvalidArgumentException
     */
    public function sendNotice(string $mail, string $template, array $param = array()){


        $key = "mail:{$template}:" . $mail;
        $ip = get_client_ip();

        if (!$mail || !validEmail($mail)) {
            throw new MailException(__('email.invalid'));
        }

        $params = array(
            "mail"=> $mail,
            "template"=> $template,
        );

        if ($param){
            $params["param"] = $param;
        }

        DB::beginTransaction();
        try {
           //发送


            $this->mail->create([
                "ip"=> $ip,
                "template"=> $template,
                "mobile"=> $mail,
                "param"=> json_encode($param),
            ]);
            DB::commit();
        }catch (MailException|\Exception $exception){
            Cache::delete($key);
            DB::rollBack();
            throw new MailException($exception->getMessage());
        }
    }

    /**
     * 校验验证码
     *
     * @param string $mail 邮箱
     * @param string $code 验证码
     * @param string $template 模版名称
     * @throws MailException|InvalidArgumentException
     */
    public function check(string $mail, string $code, string $template = "default"){
        $key = "mail:{$template}:{$mail}";
        $attemptsKey = "mail:attempts:{$template}:{$mail}";
        $lockKey = "mail:lock:{$template}:{$mail}";

        // 检查是否被锁定
        self::is_lock($lockKey);

        // 检查验证码是否存在
        if (!Cache::has($key)) {
            throw new MailException(__('messages.captcha.expired'));
        }

        // 检查尝试次数
        $attempts = Cache::get($attemptsKey, 0);
        $cacheCode = Cache::get($key);

        if ($attempts >= $this->maxAttempts) {
            $this->delete($mail, $template);
            throw new MailException(__('messages.captcha.expired'));
        }
        // 验证验证码
        if ($code != $cacheCode){
            // 记录失败次数
            $attempts++;
            Cache::put($attemptsKey, $attempts, now()->addMinutes($this->expire));
            $remaining = $this->maxAttempts - $attempts;
            // 超过最大次数，锁定
            if ($attempts >= $this->maxAttempts) {
                $lockSeconds = $this->lockMinute * 60;
                Cache::put($lockKey, time() + $lockSeconds, now()->addSeconds($lockSeconds));
                $this->delete($mail, $template);
                Cache::forget($attemptsKey);
                $message = __('messages.captcha.locked', ['minutes' => $this->lockMinute]);
            }
            $message = __('messages.verification.failed_attempts', ['remaining' => $remaining]);
            throw new MailException($message);
        }
        // 验证成功，清除验证码和尝试记录
        Cache::delete($attemptsKey);
        Cache::forget($lockKey);
    }

    /**
     * 清空指定邮箱验证码
     *
     * @param string $mail 邮箱
     * @param string $template 模版名称
     * @throws MailException
     */
    public function delete(string $mail, string $template = 'default')
    {
        $key = "mail:{$template}:" . $mail;
        $attemptsKey = "mail:attempts:{$template}:" . $mail;
        try {
            Cache::delete($key);
            Cache::delete($attemptsKey);
        }catch (InvalidArgumentException $exception){
            throw new MailException($exception->getMessage());
        }
    }

}
