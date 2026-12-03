<?php

Route::group([ 'namespace' => 'Wechat'], function () {

    Route::prefix("wechat")
        ->group(function () {
            Route::any('miniServe', 'WechatController@miniServe');
            Route::any('officialServe', 'WechatController@officialServe');
        });

    Route::middleware("admin")->prefix("admin")->group(function () {
        Route::prefix("wechat")->group(function () {
            // 自定义公众号菜单
            Route::post('publish_menu', ['uses' => 'OfficialController@publishMenu','perms' => 'app:wechat:official:menus']);

            // 公众号校验文件
            Route::post('file', ['uses' => 'OfficialController@file', 'perms' => 'app:wechat:official:file']);

            // 素材管理
            Route::group(['prefix' => 'media'], function ($router) {
                Route::get('lists', ['uses' => 'MediaController@lists', 'perms' => 'app:wechat:official:media']);
                Route::post('upload', ['uses' => 'MediaController@upload', 'perms' => 'app:wechat:official:media:upload']);
                Route::delete('delete/{mediaId}', ['uses' => 'MediaController@delete', 'perms' => 'app:wechat:official:delete']);
                Route::post('getMediaById/{type}/{mediaId}', ['uses' => 'MediaController@getMediaById']);
            });


            // 图文管理
            Route::group(['prefix' => 'draft'], function ($router) {
                Route::get('lists', ['uses' => 'DraftController@lists', 'perms' => 'app:wechat:official:draft']);
                Route::post('create', ['uses' => 'DraftController@create', 'perms' => 'app:wechat:official:draft:create']);
//                Route::put('update', ['uses' => 'DraftController@update', 'perms' => 'app:wechat:official:draft:update']);
                Route::get('findById/{mediaId?}', ['uses' => 'DraftController@findById', 'perms' => 'app:wechat:official:draft:edit']);
                Route::delete('delete/{mediaId}', ['uses' => 'DraftController@delete', 'perms' => 'app:wechat:official:draft:delete']);
                Route::post('freepublish/{mediaId}', ['uses' => 'DraftController@freepublish', 'perms' => 'app:wechat:official:draft:freepublish']);
            });

            // 图文管理
            Route::group(['prefix' => 'reply'], function ($router) {
                Route::prefix("keyword")->group(function (){
                    Route::get('lists', ['uses' => 'ReplyKeywordController@lists', 'perms' => 'app:wechat:reply:keyword']);
                    Route::post('create', ['uses' => 'ReplyKeywordController@create', 'perms' => 'app:wechat:official:reply:keyword:create']);
                    Route::put('update', ['uses' => 'ReplyKeywordController@update', 'perms' => 'app:wechat:official:reply:keyword:update']);
                    Route::get('findById/{id?}', ['uses' => 'ReplyKeywordController@findById', 'perms' => 'app:wechat:official:reply:keyword:edit']);
                    Route::delete('delete/{id}', ['uses' => 'ReplyKeywordController@delete', 'perms' => 'app:wechat:official:reply:keyword:delete']);
                });
            });

            // 发布记录
            Route::group(['prefix' => 'free_publish'], function ($router) {
                Route::get('lists', ['uses' => 'DraftController@freepublishlists', 'perms' => 'app:wechat:official:freepublish']);
                Route::delete('delete/{articleId}', ['uses' => 'DraftController@freepublishdelete', 'perms' => 'app:wechat:official:freepublish:delete']);
            });

        });
    });
});
