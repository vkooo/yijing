<?php
Route::namespace("Api")
    ->middleware(['vk-sk', 'throttle'])
    ->group(function () {
    // 账号密码登录
    Route::post('login', 'AuthController@login');
    // 注册
    Route::post('register', 'AuthController@register');

    // 通过验证码登录
    Route::post('login_by_sms', 'AuthController@loginBySms');
    // 获取登录验证码
    Route::post('get_login_sms_code', 'AuthController@getLoginSmsCode');

    // 获取登录图片验证码
    Route::get('get_captcha', 'AuthController@getCaptcha');

    Route::get('article/{id}', 'CommonController@article');
    Route::get('config_rich_text/{key}', 'CommonController@configRichText');


    // 网站初始化设置
    Route::get('website', ['uses' => 'CommonController@website']);

    Route::group(['prefix' => 'common'], function () {
        Route::get('address', ['uses' => 'CommonController@address']);
    });

    Route::group([ 'prefix' => 'authorize'], function () {
        Route::prefix("wechat")->group(function (){
            Route::post('official', 'AuthController@wechatOfficial');
            Route::post('mini', 'AuthController@wechatMini');
            Route::post('app', 'AuthController@wechatApp');
        });
    });

    Route::middleware("api") ->group(function () {
        Route::get('logout', 'AuthController@logout');
        Route::get('info', 'AuthController@info');
        Route::post('set_profile', 'AuthController@setProfile');
        Route::post('set_mobile', 'AuthController@setMobile');
        Route::post('set_password', 'AuthController@setPassword');
        Route::post('set_pay_password', 'AuthController@setPayPassword');
        Route::get('get_realname', 'AuthController@getRealname');
        Route::post('set_realname', 'AuthController@setRealname');
        Route::post('set_ali_account', 'AuthController@setAliAccount');
        Route::get('face_verify/status', 'AuthController@faceVerifyStatus');
        Route::post('face_verify/init', 'AuthController@faceVerifyInit');
        Route::post('face_verify/result', 'AuthController@faceVerifyResult');
        Route::post('upload', ['uses' => 'CommonController@upload', 'vksk' => false]);
        Route::post('get_sms_code/{template}', 'CommonController@sendSmsCode');


        Route::prefix("member")->group(function (){
            Route::prefix("address")->group(function (){
                Route::get('lists', 'AddressController@lists');
                Route::post('create', ['uses' => 'AddressController@create']);
                Route::post('setDefault/{id}', ['uses' => 'AddressController@setDefault']);
                Route::put('update', ['uses' => 'AddressController@update']);
                Route::get('findById/{id?}', ['uses' => 'AddressController@findById']);
                Route::delete('delete/{id}', ['uses' => 'AddressController@delete']);

            });

            // 银行卡
            Route::prefix("bankcard")->group(function (){
                Route::get('lists', ['uses' => 'MemberController@bankcardLists']);
                Route::post('submit', ['uses' => 'MemberController@bankcardSubmit']);
                Route::get('init', 'MemberController@bankcardInit');
            });
        });

        Route::prefix("finance")->group(function (){
            Route::get('moneyLog', 'FinanceController@moneyLog');
            Route::get('scoreLog', 'FinanceController@scoreLog');

            // 充值
            Route::prefix("charge")->group(function (){
                Route::get('lists', 'FinanceController@chargeLists');
                Route::get('init', 'FinanceController@chargeInit');
                Route::get('pay', 'FinanceController@chargePay');
                Route::get('record', 'FinanceController@chargeRecord');
                Route::post('submit', 'FinanceController@chargeSubmit');
            });
            // 提现
            Route::prefix("withdraw")->group(function (){
                Route::get('lists', 'FinanceController@withdrawLists');
                Route::get('init', 'FinanceController@withdrawInit');
                Route::get('submit', 'FinanceController@withdrawSubmit');
                Route::get('record', 'FinanceController@withdrawRecord');
                Route::post('submit', 'FinanceController@withdrawSubmit');
            });

        });

    });

});
