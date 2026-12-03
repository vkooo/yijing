<?php

namespace App\Listeners\MemberCommissionUpdated;

use App\Events\MemberCommissionUpdated;
use App\Models\Member\Member;
use App\Exceptions\GlobalException;

class NotifyMemberCommissionChange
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


        return true;
    }

}
