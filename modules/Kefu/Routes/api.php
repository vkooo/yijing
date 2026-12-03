<?php

use Illuminate\Http\Request;
use Modules\Kefu\Http\Middleware\KefuApiMiddleware;

Route::prefix("kefu")->namespace("Api")->group(function () {

    Route::middleware(KefuApiMiddleware::class)->group(function () {
        Route::get('init', ['uses' => 'KefuController@init']);
        Route::post('send', ['uses' => 'KefuController@send']);
        Route::get('history', ['uses' => 'KefuController@history']);

    });
});
