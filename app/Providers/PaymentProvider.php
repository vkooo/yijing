<?php

namespace App\Providers;

use App\Plugin\Payment\AliPayStrategy;
use App\Plugin\Payment\WechatPayStrategy;
use Illuminate\Support\ServiceProvider;

class PaymentProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('wxpay', function () {
            return new WechatPayStrategy();
        });

        $this->app->bind('alipay', function () {
            return new AliPayStrategy();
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
