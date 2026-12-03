<?php

Route::middleware("admin")->namespace("Auth")->group(function () {
    Route::post('logout', ['uses' => 'AuthController@logout']);
    Route::get('info', 'AuthController@info');
    Route::put('updateInfo', 'UserController@updateInfo');
    Route::put('updateUserPwd', 'UserController@updateUserPwd');
    Route::post('uploadAvatar', 'UserController@uploadAvatar');

    Route::get('getRouters', 'AuthController@getRouters');

    Route::group(['prefix' => 'user'], function ($router) {
        Route::get('lists', ['uses' => 'UserController@lists', 'perms' => 'user']);
        Route::get('findById/{id?}', ['uses' => 'UserController@findById', 'perms' => 'user:edit']);
        Route::get('buildForm/{id?}', ['uses' => 'UserController@buildForm', 'perms' => 'user:edit']);
        Route::post('create', ['uses' => 'UserController@create', 'perms' => 'user:create'])->name("userCreate");
        Route::put('status/{id}/{status}', ['uses' => 'UserController@status', 'perms' => 'user:update']);
        Route::put('update', ['uses' => 'UserController@update', 'perms' => 'user:update'])->name("userUpdate");
        Route::delete('delete/{ids}', ['uses' => 'UserController@delete', 'perms' => 'user:delete']);
    });

    Route::group(['prefix' => 'role'], function ($router) {
        Route::get('lists', ['uses' => 'RoleController@lists', 'perms' => 'role']);
        Route::get('selectList', ['uses' => 'RoleController@selectList', 'perms' => 'role']);
        Route::get('findById/{id?}', ['uses' => 'RoleController@findById', 'perms' => 'role:edit']);
        Route::post('create', ['uses' => 'RoleController@create', 'perms' => 'role:create']);
        Route::put('status/{id}/{status}', ['uses' => 'RoleController@status', 'perms' => 'role:update']);
        Route::put('update', ['uses' => 'RoleController@update', 'perms' => 'role:update']);
        Route::delete('delete/{ids}', ['uses' => 'RoleController@delete', 'perms' => 'role:delete']);
    });

    Route::group(['prefix' => 'menu'], function () {
        Route::get('lists', ['uses' => 'MenuController@lists', 'perms' => 'menu']);
        Route::get('findById/{id?}', ['uses' => 'MenuController@findById', 'perms' => 'menu:edit']);
        Route::post('create', ['uses' => 'MenuController@create', 'perms' => 'menu:create']);
        Route::put('status/{id}/{status}', ['uses' => 'MenuController@status', 'perms' => 'menu:update']);
        Route::put('update', ['uses' => 'MenuController@update', 'perms' => 'menu:update']);
        Route::delete('delete/{ids}', ['uses' => 'MenuController@delete', 'perms' => 'menu:delete']);
    });
});
