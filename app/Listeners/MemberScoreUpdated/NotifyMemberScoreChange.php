<?php

namespace App\Listeners\MemberScoreUpdated;

use App\Events\MemberScoreUpdated;
use App\Models\Member\Member;
use App\Exceptions\GlobalException;
use App\Models\Member\MoneyLog;
use DB;
use Illuminate\Support\Facades\Log;

class NotifyMemberScoreChange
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


        return true;
    }

}
