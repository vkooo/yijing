<?php

Route::middleware("admin")->namespace("Settings")->group(function () {


    Route::post('clear_cache', ['uses' => 'SettingController@clearCache', 'perms' => 'system:clear_cache']);
    Route::post('get_page', ['uses' => 'SettingController@getPage', 'perms' => 'system:page']);

    Route::prefix("settings")->group(function () {
        Route::group(['prefix' => 'setting', 'perms' => 'setting'], function () {
            Route::get('get/{name}/{key?}', ['uses' => 'SettingController@get']);
            Route::post('save', ['uses' => 'SettingController@save']);
        });
//
        Route::group(['prefix' => 'wechat', 'perms' => 'wechat'], function () {
            Route::post('save', ['uses' => 'WechatController@save']);

            Route::post('savePay', ['uses' => 'WechatController@savePay']);

            Route::post('upload ', ['uses' => 'WechatController@upload']);
        });

        Route::group(['prefix' => 'alipay', 'perms' => 'setting'], function () {
            Route::post('save', ['uses' => 'AlipayController@save']);

            Route::post('savePay', ['uses' => 'AlipayController@savePay']);

            Route::post('upload ', ['uses' => 'AlipayController@upload']);
        });

    });

    Route::prefix("sys_config")->group(function ($router) {
        Route::get('lists', ['uses' => 'SysConfigController@lists', 'perms' => 'system:sys_config:index']);
        Route::get('selectList', ['uses' => 'SysConfigController@selectList', 'perms' => 'system:sys_config:index']);
        Route::get('buildForm/{id?}', ['uses' => 'SysConfigController@buildForm', 'perms' => 'system:sys_config:edit']);
        Route::post('create', ['uses' => 'SysConfigController@create', 'perms' => 'system:sys_config:create'])->name("systemSysConfigCreate");
        Route::put('update', ['uses' => 'SysConfigController@update', 'perms' => 'system:sys_config:update'])->name("systemSysConfigUpdate");
        Route::get('findById/{id?}', ['uses' => 'SysConfigController@findById', 'perms' => 'system:sys_config:edit']);
        Route::delete('delete/{id}', ['uses' => 'SysConfigController@delete', 'perms' => 'system:sys_config:delete']);

        Route::get('get_config/{key}', ['uses' => 'SysConfigController@getConfig']);
        Route::post('update_config', ['uses' => 'SysConfigController@updateConfig'])->name("systemSysConfigUpdateFrom");


        Route::group(['prefix' => 'category'], function ($router) {
            Route::get('lists', ['uses' => 'SysConfigCategoryController@lists', 'perms' => 'system:sys_config:category:lists']);
            Route::get('selectList', ['uses' => 'SysConfigCategoryController@selectList', 'perms' => 'system:sys_config:index']);
            Route::get('buildForm/{id?}', ['uses' => 'SysConfigCategoryController@buildForm', 'perms' => 'system:sys_config:category:edit']);
            Route::post('create', ['uses' => 'SysConfigCategoryController@create', 'perms' => 'system:sys_config:category:create'])->name("systemSysConfigCategoryCreate");
            Route::put('update', ['uses' => 'SysConfigCategoryController@update', 'perms' => 'system:sys_config:update'])->name("systemSysConfigCategoryUpdate");
            Route::get('findById/{id?}', ['uses' => 'SysConfigCategoryController@findById', 'perms' => 'system:sys_config:edit']);
            Route::delete('delete/{id}', ['uses' => 'SysConfigCategoryController@delete', 'perms' => 'system:sys_config:category:delete']);
        });
    });
});
