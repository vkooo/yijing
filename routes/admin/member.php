<?php

Route::middleware("admin")->prefix("member")->namespace("Member")->group(function () {
    Route::get('lists', ['uses' => 'MemberController@lists', 'perms' => 'member']);
    Route::get('findById/{id?}', ['uses' => 'MemberController@findById', 'perms' => 'member:edit']);
    Route::get('buildForm/{id?}', ['uses' => 'MemberController@buildForm', 'perms' => 'member:edit']);
    Route::post('create', ['uses' => 'MemberController@create', 'perms' => 'member:create'])->name("memberCreate");
    Route::put('update', ['uses' => 'MemberController@update', 'perms' => 'member:update'])->name("memberUpdate");
    Route::get('relationGraph/{id}', ['uses' => 'MemberController@relationGraph', 'perms' => 'member:lists']);
    Route::match(['get', 'put'],'setMoney', ['uses' => 'MemberController@setMoney', 'perms' => 'member:update'])->name("memberSetMoney");
    Route::match(['get', 'put'],'setScore', ['uses' => 'MemberController@setScore', 'perms' => 'member:update'])->name("memberSetScore");
    Route::match(['get', 'put'],'setCommission', ['uses' => 'MemberController@setCommission', 'perms' => 'member:update'])->name("memberSetCommission");
    Route::match(['get', 'put'],'setPassword', ['uses' => 'MemberController@setPassword', 'perms' => 'member:update'])->name("memberSetPassword");
    Route::match(['get', 'put'],'setAgent', ['uses' => 'MemberController@setAgent', 'perms' => 'member:update'])->name("memberSetAgent");
    Route::match(['get', 'put'],'setLevel', ['uses' => 'MemberController@setLevel', 'perms' => 'member:update'])->name("memberSetLevel");
    Route::delete('delete/{ids}', ['uses' => 'MemberController@delete', 'perms' => 'member:delete']);

    Route::group(['prefix' => 'level'], function ($router) {
        Route::get('lists', ['uses' => 'LevelController@lists', 'perms' => 'member:level']);
        Route::get('selectList', ['uses' => 'LevelController@selectList', 'perms' => 'member:level']);
        Route::get('buildForm/{id?}', ['uses' => 'LevelController@buildForm', 'perms' => 'member:level:edit']);
        Route::post('create', ['uses' => 'LevelController@create', 'perms' => 'member:level:create'])->name("memberLevelCreate");
        Route::put('status/{id}/{status}', ['uses' => 'LevelController@status', 'perms' => 'member:level:status']);
        Route::get('findById/{id?}', ['uses' => 'LevelController@findById', 'perms' => 'member:level:edit']);
        Route::put('update', ['uses' => 'LevelController@update', 'perms' => 'member:level:update'])->name("memberLevelUpdate");
        Route::delete('delete/{ids}', ['uses' => 'LevelController@delete', 'perms' => 'member:level:delete']);
    });

    Route::group(['prefix' => 'logins'], function ($router) {
        Route::get('lists', ['uses' => 'MemberLoginsController@lists', 'perms' => 'member:logins']);
    });

    Route::group(['prefix' => 'bankcard'], function ($router) {
        Route::get('lists', ['uses' => 'BankcardController@lists', 'perms' => 'member:bankcard:lists']);
        Route::get('buildForm/{id?}', ['uses' => 'BankcardController@buildForm', 'perms' => 'member:bankcard:edit']);
        Route::post('create', ['uses' => 'BankcardController@create', 'perms' => 'member:bankcard:create'])->name("memberBankcardCreate");
        Route::put('update', ['uses' => 'BankcardController@update', 'perms' => 'member:bankcard:update'])->name("memberBankcardUpdate");
        Route::get('findById/{id?}', ['uses' => 'BankcardController@findById', 'perms' => 'member:bankcard:edit']);
        Route::delete('delete/{id}', ['uses' => 'BankcardController@delete', 'perms' => 'member:bankcard:delete']);
    });

    Route::group(['prefix' => 'realname'], function ($router) {
        Route::get('lists', ['uses' => 'RealnameController@lists', 'perms' => 'member:realname:lists']);
        Route::get('buildForm/{id?}', ['uses' => 'RealnameController@buildForm', 'perms' => 'member:realname:edit']);
        Route::post('create', ['uses' => 'RealnameController@create', 'perms' => 'member:realname:create'])->name("memberRealnameCreate");
        Route::put('update', ['uses' => 'RealnameController@update', 'perms' => 'member:realname:update'])->name("memberRealnameUpdate");
        Route::get('findById/{id?}', ['uses' => 'RealnameController@findById', 'perms' => 'member:realname:edit']);
        Route::delete('delete/{id}', ['uses' => 'RealnameController@delete', 'perms' => 'member:realname:delete']);
    });
});
