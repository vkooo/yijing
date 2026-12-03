<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('poster')->namespace("Api")->group(function() {
    Route::prefix('invitation')->group(function() {
        Route::get('/lists', 'InvitationController@lists');
        Route::get('/findById/{id}', 'InvitationController@findById');
        Route::get('/generate/{id}', 'InvitationController@generate');
    });
});
