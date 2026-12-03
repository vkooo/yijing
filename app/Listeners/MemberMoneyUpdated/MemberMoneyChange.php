<?php

namespace App\Listeners\MemberMoneyUpdated;

use App\Events\MemberMoneyUpdated;
use App\Models\Member\Member;
use App\Exceptions\GlobalException;
use App\Models\Member\MoneyLog;
use DB;
use Illuminate\Support\Facades\Log;

class MemberMoneyChange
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
     * @param MemberMoneyUpdated $event
     * @return false
     * @throws GlobalException
     */
    public function handle(MemberMoneyUpdated $event): bool
    {
        $params = $event->data;
        Log::info("更改余额 => ".json_encode($params));

        if(!isset($params["memberId"]) || !isset($params["money"]) || !isset($params["type"]) || !isset($params["action"])){
            return true;
        }
        //  int $memberId 用户id
        $memberId = $params["memberId"];
        // float $money 金额
        $money = $params["money"];
        // string $memo 标题
        $memo = $params["memo"];
        // int $type 1增 2减 3最终
        // init $action 来源
        $action = $params["action"];

        $type = $params["type"];
        $orderId = $params["order_id"] ?? 0;
        $member = Member::select(["id", "money"])->find($memberId);
        if ($member){
            // 当前余额（变更前余额）
            $before = $member->money? $member->money: 0;
            $var = $before - $money;

            if($type == 2 && $var < 0){
                Log::info("用户 {$params['memberId']} 余额不足：当前余额 {$before}，还需 {$var} 分");
                throw new GlobalException("当前余额{$before}，还差{$var}元，请充值！");
//                return false;
            }

            // 变更后的余额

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
                MoneyLog::create([
                    "member_id"=> $memberId,
                    "memo"=> $memo,
                    "before"=> $before,
                    "after"=> $after,
                    "money"=> $money,
                    "order_id"=> $orderId,
                    "action"=> $action,
                    "type"=> $type,
                    "create_id"=> request("req_user_id", 0)
                ]);
                $member->money = $after;
                $member->save();
                DB::commit();
                Log::info("{$memberId}----更改余额成功");
            } catch (\Exception $e) {
                DB::rollBack();
                Log::info("{$memberId}----更改余额失败----" . $e->getMessage());
                throw new GlobalException("更改余额失败," . $e->getMessage());
//                return false;
            }
        }

        return true;
    }

}
