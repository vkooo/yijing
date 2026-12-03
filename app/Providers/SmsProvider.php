<?php

namespace App\Providers;

use App\Plugin\Sms\AliyunSms;
use App\Plugin\Sms\FeigeSms;
use App\Plugin\Sms\TencentSms;
use Illuminate\Support\ServiceProvider;

class SmsProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('AliyunSms', function ($app, $params) {
            if (isset($params["secretID"]) && isset($params["secretKey"])){
                return new AliyunSms($params["secretID"], $params["secretKey"]);
            }else{
                return new AliyunSms();
            }
        });

        $this->app->bind('TencentSms', function ($app, $params) {
            if (isset($params["secretID"]) && isset($params["secretKey"])){
                return new TencentSms($params["secretID"], $params["secretKey"]);
            }else{
                return new TencentSms();
            }
        });

        $this->app->bind('TencentCloud', function ($app, $params) {
            if (isset($params["secretID"]) && isset($params["secretKey"])){
                return new TencentSms($params["secretID"], $params["secretKey"]);
            }else{
                return new TencentSms();
            }
        });

        $this->app->bind('FeigeSms', function ($app, $params) {
            if (isset($params["secretID"]) && isset($params["secretKey"])){
                return new FeigeSms($params["secretID"], $params["secretKey"]);
            }else{
                return new FeigeSms();
            }
        });

        $this->app->bind('FeigeCloud', function ($app, $params) {
            if (isset($params["secretID"]) && isset($params["secretKey"])){
                return new FeigeSms($params["secretID"], $params["secretKey"]);
            }else{
                return new FeigeSms();
            }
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
