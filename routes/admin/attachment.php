<?php

Route::middleware("admin")->prefix("attachment")
    ->namespace("Attachment")->group(function () {
        Route::get('init', ['uses' => 'AttachmentController@init']);

        Route::get('lists', ['uses' => 'AttachmentController@lists']);
        Route::delete('delete', ['uses' => 'AttachmentController@delete']);
        Route::post('upload', ['uses' => 'AttachmentController@upload']);
        Route::get('fileMd5', ['uses' => 'AttachmentController@fileMd5']);
        Route::put('move', ['uses' => 'AttachmentController@move', 'perms' => 'move']);
        Route::put('editName', ['uses' => 'AttachmentController@editName']);

        Route::group(['prefix' => 'category'], function ($router) {
            Route::get('lists', ['uses' => 'CategoryController@lists']);
//            , 'perms' => 'attachment:category:create'
            Route::get('buildForm/{id?}', ['uses' => 'CategoryController@buildForm']);
            Route::get('selectList', ['uses' => 'CategoryController@selectList']);
            Route::post('create', ['uses' => 'CategoryController@create'])->name("attachmentCategoryCreate");
            Route::put('update', ['uses' => 'CategoryController@update'])->name("attachmentCategoryUpdate");
            Route::get('findById/{id?}', ['uses' => 'CategoryController@findById']);
            Route::delete('delete/{id}', ['uses' => 'CategoryController@delete']);
        });
        Route::post('callback', ['uses' => 'AttachmentController@callback']);
});
