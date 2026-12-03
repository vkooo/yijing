<?php

namespace App\Providers;

use App\Plugin\Wechat;
use Illuminate\Support\ServiceProvider;

class WechatProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {

        $this->app->singleton('wechat.official', function ($app) {
            return new Wechat("official");
        });

        $this->app->singleton('wechat.mini', function ($app) {
            return new Wechat("mini");
        });

        $this->app->singleton('wechat.app', function ($app) {
            return new Wechat("app");
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
