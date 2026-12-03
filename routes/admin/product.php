<?php

Route::middleware("admin")->prefix("product")->namespace("Product")->group(function () {
    Route::get('lists', ['uses' => 'ProductController@lists', 'perms' => 'product']);
    Route::post('create', ['uses' => 'ProductController@create', 'perms' => 'product:create']);
    Route::put('update', ['uses' => 'ProductController@update', 'perms' => 'product:update']);
    Route::get('findById/{id?}', ['uses' => 'ProductController@findById', 'perms' => 'product:edit']);
    Route::delete('delete/{id}', ['uses' => 'ProductController@delete', 'perms' => 'product:delete']);

    Route::group(['prefix' => 'category'], function ($router) {
        Route::get('lists', ['uses' => 'CategoryController@lists', 'perms' => 'product:category']);
        Route::post('create', ['uses' => 'CategoryController@create', 'perms' => 'product:category:create']);
        Route::put('update', ['uses' => 'CategoryController@update', 'perms' => 'product:category:update']);
        Route::get('findById/{id?}', ['uses' => 'CategoryController@findById', 'perms' => 'product:category:edit']);
        Route::delete('delete/{id}', ['uses' => 'CategoryController@delete', 'perms' => 'product:category:delete']);
    });

    Route::group(['prefix' => 'guarantee'], function ($router) {
        Route::get('lists', ['uses' => 'GuaranteeController@lists', 'perms' => 'product:guarantee']);
        Route::post('create', ['uses' => 'GuaranteeController@create', 'perms' => 'product:guarantee:create']);
        Route::put('update', ['uses' => 'GuaranteeController@update', 'perms' => 'product:guarantee:update']);
        Route::get('findById/{id?}', ['uses' => 'GuaranteeController@findById', 'perms' => 'product:guarantee:edit']);
        Route::delete('delete/{id}', ['uses' => 'GuaranteeController@delete', 'perms' => 'product:guarantee:delete']);
    });

    Route::group(['prefix' => 'description'], function ($router) {
        Route::get('lists', ['uses' => 'DescriptionController@lists', 'perms' => 'product:description']);
        Route::post('create', ['uses' => 'DescriptionController@create', 'perms' => 'product:description:create']);
        Route::put('update', ['uses' => 'DescriptionController@update', 'perms' => 'product:description:update']);
        Route::get('findById/{id?}', ['uses' => 'DescriptionController@findById', 'perms' => 'product:description:edit']);
        Route::delete('delete/{id}', ['uses' => 'DescriptionController@delete', 'perms' => 'product:description:delete']);
    });

    Route::group(['prefix' => 'group'], function ($router) {
        Route::get('lists', ['uses' => 'GroupController@lists', 'perms' => 'product:group']);
        Route::post('create', ['uses' => 'GroupController@create', 'perms' => 'product:group:create']);
        Route::put('update', ['uses' => 'GroupController@update', 'perms' => 'product:group:update']);
        Route::get('findById/{id?}', ['uses' => 'GroupController@findById', 'perms' => 'product:group:edit']);
        Route::delete('delete/{id}', ['uses' => 'GroupController@delete', 'perms' => 'product:group:delete']);
    });
});
