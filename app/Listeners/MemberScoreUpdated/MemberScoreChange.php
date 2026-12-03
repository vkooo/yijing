<?php

namespace App\Listeners\MemberScoreUpdated;

use App\Events\MemberScoreUpdated;
use App\Exceptions\GlobalException;
use App\Models\Member\Member;
use App\Models\Member\ScoreLog;
use Illuminate\Support\Facades\DB;
use Log;

class MemberScoreChange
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
     * @param MemberScoreUpdated $event
     * @return false
     * @throws GlobalException
     */
    public function handle(MemberScoreUpdated $event): bool
    {
        $params = $event->data;
        Log::info("更改积分=>" . json_encode($params));

        if(!isset($params["memberId"]) || !isset($params["score"]) || !isset($params["type"]) || !isset($params["action"])){
            return true;
        }

        // int $memberId 用户id
        $memberId = $params["memberId"];
        // float $score 积分
        $score = $params["score"];
        // string $memo 标题
        $memo = $params["memo"];
        // int $type 1增 2减 3最终
        $type = $params["type"];

        // int $action 操作类型
        $action = $params["action"];
        $orderId = $params["order_id"] ?? 0;


        $member = Member::select(["id", "score"])->find($memberId);
        if ($member){
            // 当前积分（变更前积分）
            $before = $member->score;
            $var = $before - $score;
            if($type == 2 && $var < 0){
                Log::info("用户 {$params['memberId']} 积分不足：当前积分 {$before}，还需 {$var} 分");
                throw new GlobalException("当前积分{$before}，还差{$var}分，快去获取吧！");
//                return false;
            }
            // 最终变更后的积分
            if ($type == 3){
                $after = $score;
                $type = $var < 0 ? 1: 2;
                $score = abs($var);
            }else{
                $after = $type == 1? $before + $score: $var;
            }
            if ($after < 0){
                $after = 0;
            }
            DB::beginTransaction();
            try {
                ScoreLog::create([
                    "member_id"=> $memberId,
                    "memo"=> $memo,
                    "before"=> $before,
                    "after"=> $after,
                    "score"=> $score,
                    "action"=> $action,
                    "order_id"=> $orderId,
                    "type"=> $type,
                    "create_id"=> request("req_user_id", 0)
                ]);
                $member->score = $after;
                $member->save();
                DB::commit();
                Log::info("{$memberId}----更改积分成功");
            } catch (\Exception $e) {
                DB::rollBack();
                Log::info("{$memberId}----更改积分失败----" . $e->getMessage());
                throw new GlobalException("更改积分失败," . $e->getMessage());
//                return false;
            }
        }

        return true;
    }
}
