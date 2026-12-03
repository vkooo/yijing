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

use Modules\Kefu\Http\Middleware\KefuSerMiddleware;

Route::namespace("Ser")->group(function () {
    Route::post('login', ['uses' => 'AuthController@login']);
    Route::get('getCaptcha', ['uses' => 'AuthController@getCaptcha']);


    Route::middleware(KefuSerMiddleware::class)->group(function () {
        Route::get('info', ['uses' => 'AuthController@info']);
        Route::get('logout', ['uses' => 'AuthController@logout']);

        Route::post('init', ['uses' => 'ChatController@init']);
        Route::post('send', ['uses' => 'ChatController@send']);
        Route::get('history', ['uses' => 'ChatController@history']);
        Route::get('quick_messages', ['uses' => 'ChatController@quickMessages']);

        Route::group(['prefix' => 'member'], function ($router) {
            Route::get('lists', ['uses' => 'MemberController@lists']);
            Route::put('{memberId}/tags', ['uses' => 'MemberController@updateTags']);
        });
        Route::post('upload', ['uses' => 'ChatController@upload']);
    });
});
