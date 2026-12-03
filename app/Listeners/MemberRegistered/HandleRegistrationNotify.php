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

namespace App\Listeners\MemberRegistered;

use App\Events\MemberMoneyUpdated;
use App\Events\MemberRegistered;
use App\Exceptions\GlobalException;
use App\Models\Member\InvitationRecord;
use App\Models\Member\Member;
use App\Utils\MailUtil;
use Mail;

/**
 * 注册完成后Email通知
 */
class HandleRegistrationNotify
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     * 注册完成后Email通知
     * @param MemberRegistered $event
     * @return false
     * @throws GlobalException
     */
    public function handle(MemberRegistered $event): bool
    {
        $member = $event->member;

        try {
            MailUtil::configureMailer();
            Mail::send('emails.register_success', array(
                "email"=> $member->email,
                "password"=> $member->raw_password,
            ), function ($message) use ($member) {
                $message->to($member->email)->subject('注册成功通知');
            });
        }catch (\Exception $e){

        }

        return true;
    }

}
