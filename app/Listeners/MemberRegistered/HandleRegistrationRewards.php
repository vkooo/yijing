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

/**
 * 处理注册奖励
 */
class HandleRegistrationRewards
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
     *
     * @param MemberRegistered $event
     * @return false
     * @throws GlobalException
     */
    public function handle(MemberRegistered $event): bool
    {
        $member = $event->member;

        // 邀请新人得奖励
        $ii = request()->input("ii");
        if ($ii){
            $parent_id = Member::where("code", $ii)->value("id");
            if ($parent_id){
                Member::where("id", $member->id)->update([
                    "parent_id" => $parent_id,
                ]);
                $commission = config("commission.set.basic");
                $amount = $commission["agent_reward"]? $commission["agent_reward"]: 0;
                $count = InvitationRecord::where("member_id", $parent_id)->count();

                // 超过总次数不再享有邀请奖励 0表示不限制
                if ($count >= $commission["agent_reward_count"] && $commission["agent_reward_count"] > 0){
                    $amount = 0;
                }

                // 当天超过次数不再享有邀请奖励 0表示不限制
                if ($commission["agent_reward_day"] >= 0 && $count > $commission["agent_reward_day"]){
                    $amount = 0;
                }

                InvitationRecord::create([
                    "member_id"=> $parent_id,
                    "parent_id"=> $member->id,
                    "amount"=> $amount,
                ]);

                if ($amount){
                    $params = [
                        "memberId"=> $parent_id,
                        "money"=> $amount,
                        "memo"=> "邀请新用户",
                        "type"=> 1,
                        "action"=> 3
                    ];
                    event(new MemberMoneyUpdated($params));
                }
            }
        }
        return true;
    }

}
