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

Route::group(['perms' => 'addons', "prefix"=> "article", "namespace"=> "Admin"], function () {
    Route::group(['perms' => 'article'], function () {
        Route::group(["prefix"=> "category"], function () {
            Route::get('lists', ['uses' => 'ArticleCategoryController@lists', 'perms' => 'article:category']);
            Route::get('selectList', ['uses' => 'ArticleCategoryController@selectList', 'perms' => 'article:category']);
            Route::get('buildForm/{id?}', ['uses' => 'ArticleCategoryController@buildForm', 'perms' => 'article:category:edit']);
            Route::post('create', ['uses' => 'ArticleCategoryController@create', 'perms' => 'article:category:create'])->name("articleCategoryCreate");
            Route::put('status/{id}/{status}', ['uses' => 'ArticleCategoryController@status', 'perms' => 'article:category:update']);
            Route::get('findById/{id?}', ['uses' => 'ArticleCategoryController@findById', 'perms' => 'article:category:edit']);
            Route::put('update', ['uses' => 'ArticleCategoryController@update', 'perms' => 'article:category:update'])->name("articleCategoryUpdate");
            Route::delete('delete/{ids}', ['uses' => 'ArticleCategoryController@delete', 'perms' => 'article:category:delete']);
        });

        Route::group(["prefix"=> "tags"], function () {
            Route::get('lists', ['uses' => 'ArticleTagsController@lists', 'perms' => 'article:tags']);
            Route::get('selectList', ['uses' => 'ArticleTagsController@selectList', 'perms' => 'article:tags']);
            Route::get('buildForm/{id?}', ['uses' => 'ArticleTagsController@buildForm', 'perms' => 'article:tags:edit']);
            Route::post('create', ['uses' => 'ArticleTagsController@create', 'perms' => 'article:tags:create'])->name("articleTagsCreate");
            Route::put('status/{id}/{status}', ['uses' => 'ArticleTagsController@status', 'perms' => 'article:tags:update']);
            Route::get('findById/{id?}', ['uses' => 'ArticleTagsController@findById', 'perms' => 'article:tags:edit']);
            Route::put('update', ['uses' => 'ArticleTagsController@update', 'perms' => 'article:tags:update'])->name("articleTagsUpdate");
            Route::delete('delete/{ids}', ['uses' => 'ArticleTagsController@delete', 'perms' => 'article:tags:delete']);
        });

        Route::get('lists', ['uses' => 'ArticleController@lists', 'perms' => 'article:index']);
        Route::post('create', ['uses' => 'ArticleController@create', 'perms' => 'article:create']);
        Route::put('status/{id}/{status}', ['uses' => 'ArticleController@status', 'perms' => 'article:update']);
        Route::get('findById/{id?}', ['uses' => 'ArticleController@findById', 'perms' => 'article:edit']);
        Route::put('update', ['uses' => 'ArticleController@update', 'perms' => 'article:update']);
        Route::delete('delete/{ids}', ['uses' => 'ArticleController@delete', 'perms' => 'article:delete']);
    });
});
