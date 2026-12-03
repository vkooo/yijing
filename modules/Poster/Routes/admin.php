<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['perms' => 'addons', "prefix"=> "poster", "namespace"=> "Admin"], function () {
    Route::group(['perms' => 'poster'], function () {
        Route::group(["prefix"=> "product"], function () {
            Route::get('lists', ['uses' => 'ProductController@lists', 'perms' => 'poster:product']);
            Route::post('create', ['uses' => 'ProductController@create', 'perms' => 'poster:product:create']);
            Route::put('status/{id}/{status}', ['uses' => 'ProductController@status', 'perms' => 'poster:product:update']);
            Route::get('findById/{id?}', ['uses' => 'ProductController@findById', 'perms' => 'poster:product:edit']);
            Route::put('update', ['uses' => 'ProductController@update', 'perms' => 'poster:product:update']);
            Route::delete('delete/{ids}', ['uses' => 'ProductController@delete', 'perms' => 'poster:product:delete']);
        });
        Route::group(["prefix"=> "invitation"], function () {
            Route::get('lists', ['uses' => 'InvitationController@lists', 'perms' => 'poster:invitation']);
            Route::post('create', ['uses' => 'InvitationController@create', 'perms' => 'poster:invitation:create']);
            Route::put('status/{id}/{status}', ['uses' => 'InvitationController@status', 'perms' => 'poster:invitation:update']);
            Route::get('findById/{id?}', ['uses' => 'InvitationController@findById', 'perms' => 'poster:invitation:edit']);
            Route::put('update', ['uses' => 'InvitationController@update', 'perms' => 'poster:invitation:update']);
            Route::delete('delete/{ids}', ['uses' => 'InvitationController@delete', 'perms' => 'poster:invitation:delete']);
        });
    });
});
