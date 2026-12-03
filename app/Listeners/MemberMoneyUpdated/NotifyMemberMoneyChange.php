<?php

namespace App\Listeners\MemberMoneyUpdated;

use App\Events\MemberMoneyUpdated;
use App\Models\Member\Member;
use App\Exceptions\GlobalException;
use App\Models\Member\MoneyLog;
use DB;
use Illuminate\Support\Facades\Log;

class NotifyMemberMoneyChange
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

        return true;
    }

}
