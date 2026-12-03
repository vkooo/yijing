<?php

namespace App\Jobs;

use App\Services\Member\MemberService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Carbon;

/**
 * 会员等级过期任务
 */
class MemberLevelExpiredJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $memberId;

    /**
     * @param $memberId //用户id
     *
     */
    public function __construct($memberId)
    {
        $this->memberId = $memberId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $memberId = $this->memberId;
        \Log::info("修改会员过期时间队列执行，用户id===>>>" . $memberId);
        $service = app()->make(MemberService::class);
        $member = $service->findById($memberId);
        if (!empty($member)){
            if ($member->level_expired_at && Carbon::parse($member->level_expired_at)->lt(now())) {
                $service->update([
                    "id"=> $memberId,
                    "level_expired_at"=> null,
//                    "level_id"=> 0,
                ]);
            }
        }

    }
}
