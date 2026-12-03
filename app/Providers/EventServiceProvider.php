<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'App\Events\UserEvent' => [
            'App\Listeners\User\UserActionNotifyListeners',
        ],
        /**
         * 用户注册事件
         */
        'App\Events\MemberRegistered' => [
            'App\Listeners\MemberRegistered\HandleRegistrationInit',
            'App\Listeners\MemberRegistered\HandleRegistrationRewards',
            'App\Listeners\MemberRegistered\HandleRegistrationNotify',
        ],
        /**
         * 用户更改金额事件
         */
        'App\Events\MemberMoneyUpdated' => [
            'App\Listeners\MemberMoneyUpdated\MemberMoneyChange',
            'App\Listeners\MemberMoneyUpdated\NotifyMemberMoneyChange',
        ],
        /**
         * 用户更改积分事件
         */
        'App\Events\MemberScoreUpdated' => [
            'App\Listeners\MemberScoreUpdated\MemberScoreChange',
            'App\Listeners\MemberScoreUpdated\NotifyMemberScoreChange',
        ],
        /**
         * 用户更改佣金事件
         */
        'App\Events\MemberCommissionUpdated' => [
            'App\Listeners\MemberCommissionUpdated\MemberCommissionChange',
            'App\Listeners\MemberCommissionUpdated\NotifyMemberCommissionChange',
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        //
    }
}
