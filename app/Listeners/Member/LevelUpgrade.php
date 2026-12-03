<?php

namespace App\Listeners\Member;

use App\Events\MemberEvent;
use App\Models\Member\MemberLevel;
use App\Models\Member\Member as MemberModel;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Log;

class LevelUpgrade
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
     * @param  MemberEvent  $event
     * @return false
     */
    public function handle(MemberEvent $event): bool
    {
        $params = $event->data;
        // int $memberId 用户id
        if(!isset($params["memberId"])){
            return false;
        }

        $memberId = $params["memberId"];
        Log::info("用户升级-------" . $memberId);

        $member = MemberModel::find($memberId);
        if (empty($member->level_id)){
            $memberlevel = MemberLevel::orderBy("level","asc")->first();
        }else{
            $memberlevel = MemberLevel::find($member->level_id);
        }
        if (!$memberlevel){
            return true;
        }
        $collection = MemberLevel::where("level", ">", $memberlevel->level)
//            ->where("status", 2)
            ->orderBy("level", "desc")->select();
        return true;

//        $amount = model("Order")->where("status", 3)->where("member_id", $params["member_id"])->sum("amount");
//        foreach ($collection as $item){
//            if ($amount >= $item->money){
//                $member->level_id = $item->id;
//                $member->save();
//                break;
//            }
//        }
    }
}
