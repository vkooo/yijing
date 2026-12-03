<?php

Route::middleware("admin")->prefix("finance")->namespace("Finance")->group(function () {
    Route::get('moneyLog', ['uses' => 'MoneyLogController@lists', 'perms' => 'finance:moneyLog']);
    Route::get('scoreLog', ['uses' => 'ScoreLogController@lists', 'perms' => 'finance:scoreLog']);
    Route::get('commissionLog', ['uses' => 'CommissionLogController@lists', 'perms' => 'finance:commissionLog']);

    Route::group(['prefix' => 'payment/channel'], function () {
        Route::get('lists', ['uses' => 'PaymentChannelController@lists', 'perms' => 'finance:payment:lists']);
        Route::get('findById/{id}', ['uses' => 'PaymentChannelController@findById', 'perms' => 'finance:payment:edit']);
        Route::post('create', ['uses' => 'PaymentChannelController@create', 'perms' => 'finance:payment:create']);
        Route::put('update', ['uses' => 'PaymentChannelController@update', 'perms' => 'finance:payment:update']);
        Route::delete('delete/{id}', ['uses' => 'PaymentChannelController@delete', 'perms' => 'finance:payment:delete']);
    });


    Route::group(['prefix' => 'withdraw'], function ($router) {
        Route::group(['prefix' => 'rule'], function ($router) {
            Route::get('lists', ['uses' => 'WithdrawRuleController@lists', 'perms' => 'finance:withdraw:rule:lists']);
            Route::get('buildForm/{id?}', ['uses' => 'WithdrawRuleController@buildForm', 'perms' => 'finance:withdraw:rule:edit']);
            Route::post('create', ['uses' => 'WithdrawRuleController@create', 'perms' => 'finance:withdraw:rule:create'])->name("financeWithdrawRuleCreate");
            Route::put('update', ['uses' => 'WithdrawRuleController@update', 'perms' => 'finance:withdraw:rule:update'])->name("financeWithdrawRuleUpdate");
            Route::get('findById/{id?}', ['uses' => 'WithdrawRuleController@findById', 'perms' => 'finance:withdraw:rule:edit']);
            Route::delete('delete/{id}', ['uses' => 'WithdrawRuleController@delete', 'perms' => 'finance:withdraw:rule:delete']);
        });
        Route::group(['prefix' => 'record'], function ($router) {
            Route::get('lists', ['uses' => 'WithdrawRecordController@lists', 'perms' => 'finance:withdraw:record:lists']);
            Route::put('update', ['uses' => 'WithdrawRecordController@update', 'perms' => 'finance:withdraw:record:update']);
            Route::get('findById/{id?}', ['uses' => 'WithdrawRecordController@findById']);
        });
    });

    Route::group(['prefix' => 'charge'], function ($router) {
        Route::group(['prefix' => 'rule'], function ($router) {
            Route::get('lists', ['uses' => 'ChargeRuleController@lists', 'perms' => 'finance:charge:rule:lists']);
            Route::get('buildForm/{id?}', ['uses' => 'ChargeRuleController@buildForm', 'perms' => 'finance:charge:rule:edit']);
            Route::post('create', ['uses' => 'ChargeRuleController@create', 'perms' => 'finance:charge:rule:create'])->name("financeChargeRuleCreate");
            Route::put('update', ['uses' => 'ChargeRuleController@update', 'perms' => 'finance:charge:rule:update'])->name("financeChargeRuleUpdate");
            Route::get('findById/{id?}', ['uses' => 'ChargeRuleController@findById', 'perms' => 'finance:charge:rule:edit']);
            Route::delete('delete/{id}', ['uses' => 'ChargeRuleController@delete', 'perms' => 'finance:charge:rule:delete']);
        });
        Route::group(['prefix' => 'record'], function ($router) {
            Route::get('lists', ['uses' => 'ChargeRecordController@lists', 'perms' => 'finance:charge:record:lists']);
            Route::put('update', ['uses' => 'ChargeRecordController@update', 'perms' => 'finance:charge:record:update']);
            Route::get('findById/{id?}', ['uses' => 'ChargeRecordController@findById']);
        });
    });

    Route::group(['prefix' => 'bankcard'], function ($router) {
        Route::get('lists', ['uses' => 'BankcardController@lists', 'perms' => 'finance:bankcard:lists']);
        Route::get('buildForm/{id?}', ['uses' => 'BankcardController@buildForm', 'perms' => 'finance:bankcard:edit']);
        Route::post('create', ['uses' => 'BankcardController@create', 'perms' => 'finance:bankcard:create'])->name("financeBankcardCreate");
        Route::put('update', ['uses' => 'BankcardController@update', 'perms' => 'finance:bankcard:update'])->name("financeBankcardUpdate");
        Route::get('findById/{id?}', ['uses' => 'BankcardController@findById', 'perms' => 'finance:bankcard:edit']);
        Route::delete('delete/{id}', ['uses' => 'BankcardController@delete', 'perms' => 'finance:bankcard:delete']);
    });

});
