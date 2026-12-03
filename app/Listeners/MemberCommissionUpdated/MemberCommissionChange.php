<?php

namespace App\Listeners\MemberCommissionUpdated;

use App\Events\MemberCommissionUpdated;
use App\Exceptions\GlobalException;
use App\Models\Member\CommissionLog;
use App\Models\Member\Member;
use Illuminate\Support\Facades\DB;
use Log;

class MemberCommissionChange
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
     * @param MemberCommissionUpdated $event
     * @return false
     * @throws GlobalException
     */
    public function handle(MemberCommissionUpdated $event): bool
    {
        $params = $event->data;
        Log::info("更改佣金=>" . json_encode($params));

        if(!isset($params["memberId"]) || !isset($params["money"]) || !isset($params["type"]) || !isset($params["action"])){
            return true;
        }

        // int $memberId 用户id
        $memberId = $params["memberId"];
        // float $money 佣金
        $money = $params["money"];
        // string $memo 标题
        $memo = $params["memo"];
        // int $type 1增 2减 3最终
        $type = $params["type"];



        $levelId = $params["level_id"]??0;
        $sourceId = $params["source_id"]??0;
        // int $action 操作类型
        $action = $params["action"];


        $member = Member::find($memberId);
        if ($member){
            // 当前佣金（变更前佣金）
            $before = $member->commission;
            $var = $before - $money;
            if($type == 2 && $var < 0){
                Log::info("用户 {$params['memberId']} 佣金不足：当前佣金 {$before}，还需 {$var} U");
                throw new GlobalException("当前佣金{$before}，还差{$var}U");
//                return false;
            }
            // 最终变更后的积分
            if ($type == 3){
                $after = $money;
                $type = $var < 0 ? 1: 2;
                $money = abs($var);
            }else{
                $after = $type == 1? $before + $money: $var;
            }
            if ($after < 0){
                $after = 0;
            }
            DB::beginTransaction();
            try {
                CommissionLog::create([
                    "member_id"=> $memberId,
                    "memo"=> $memo,
                    "before"=> $before,
                    "after"=> $after,
                    "money"=> $money,
                    "type"=> $type,

                    "level_id"=> $levelId,
                    "source_id"=> $sourceId,
                    "action"=> $action,
                    "create_id"=> request("req_user_id", 0)
                ]);
                $member->commission = $after;
                $member->save();
                DB::commit();
                Log::info("{$memberId}----更改佣金成功");
            } catch (\Exception $e) {
                DB::rollBack();
                Log::info("{$memberId}----更改佣金失败----" . $e->getMessage());
                throw new GlobalException("更改佣金失败," . $e->getMessage());
//                return false;
            }
        }

        return true;
    }
}
