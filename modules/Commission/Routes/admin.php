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

Route::group(['perms' => 'addons', "prefix"=> "commission", "namespace"=> "Admin"], function () {
    Route::group(['perms' => 'commission'], function () {
        Route::group(["prefix"=> "agent"], function () {
            Route::get('lists', ['uses' => 'AgentController@lists', 'perms' => 'commission:agent']);
            Route::put('status/{id}/{status}', ['uses' => 'AgentController@status', 'perms' => 'commission:agent:update']);
            Route::get('findById/{id?}', ['uses' => 'AgentController@findById', 'perms' => 'commission:agent:edit']);
        });

        Route::group(["prefix"=> "level"], function () {
            Route::get('lists', ['uses' => 'LevelController@lists', 'perms' => 'commission:level']);
            Route::post('create', ['uses' => 'LevelController@create', 'perms' => 'commission:level:create']);
            Route::put('status/{id}/{status}', ['uses' => 'LevelController@status', 'perms' => 'commission:level:update']);
            Route::get('findById/{id?}', ['uses' => 'LevelController@findById', 'perms' => 'commission:level:edit']);
            Route::put('update', ['uses' => 'LevelController@update', 'perms' => 'commission:level:update']);
            Route::delete('delete/{ids}', ['uses' => 'LevelController@delete', 'perms' => 'commission:level:delete']);
        });
    });
});

