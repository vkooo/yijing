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
Route::group(['perms' => 'addons', "prefix"=> "kefu", "namespace"=> "Admin"], function () {
    Route::group(['perms' => 'kefu'], function () {
        Route::get('lists', ['uses' => 'KefuController@lists', 'perms' => 'kefu']);
        Route::get('buildForm/{id?}', ['uses' => 'KefuController@buildForm', 'perms' => 'kefu:edit']);
        Route::post('create', ['uses' => 'KefuController@create', 'perms'=> 'kefu:create'])->name("kefuCreate");
        Route::put('status/{id}/{status}', ['uses' => 'KefuController@status', 'perms'=> 'kefu:update']);
        Route::get('findById/{id?}', ['uses' => 'KefuController@findById', 'perms'=> 'kefu:edit']);
        Route::put('update', ['uses' => 'KefuController@update', 'perms'=> 'kefu:update'])->name("kefuUpdate");
        Route::delete('delete/{ids}', ['uses' => 'KefuController@delete', 'perms'=> 'kefu:delete']);

        Route::group(["prefix"=> "relations"], function () {
            Route::get('/lists', ['uses' => 'KefuController@relationsLists']);
            Route::get('/history', ['uses' => 'KefuController@relationsHistory']);
        });


        Route::group(["prefix"=> "lexicon"], function () {
            Route::get('lists', ['uses' => 'KefuLexiconController@lists', 'perms' => 'kefu:lexicon:index']);
            Route::get('buildForm/{id?}', ['uses' => 'KefuLexiconController@buildForm', 'perms' => 'kefu:lexicon:edit']);
            Route::post('create', ['uses' => 'KefuLexiconController@create', 'perms'=> 'kefu:lexicon:create'])->name("kefuLexiconCreate");
            Route::put('status/{id}/{status}', ['uses' => 'KefuLexiconController@status', 'perms'=> 'kefu:lexicon:update']);
            Route::get('findById/{id?}', ['uses' => 'KefuLexiconController@findById', 'perms'=> 'kefu:lexicon:edit']);
            Route::put('update', ['uses' => 'KefuLexiconController@update', 'perms'=> 'kefu:lexicon:update'])->name("kefuLexiconUpdate");
            Route::delete('delete/{ids}', ['uses' => 'KefuLexiconController@delete', 'perms'=> 'kefu:lexicon:delete']);

            Route::group(["prefix"=> "category"], function () {
                Route::get('lists', ['uses' => 'KefuLexiconCategoryController@lists', 'perms' => 'kefu:lexicon:category']);
                Route::get('buildForm/{id?}', ['uses' => 'KefuLexiconCategoryController@buildForm', 'perms' => 'kefu:lexicon:category:edit']);
                Route::post('create', ['uses' => 'KefuLexiconCategoryController@create', 'perms'=> 'kefu:lexicon:category:create'])->name("kefuLexiconCategoryCreate");
                Route::put('status/{id}/{status}', ['uses' => 'KefuLexiconCategoryController@status', 'perms'=> 'kefu:lexicon:category:update']);
                Route::get('findById/{id?}', ['uses' => 'KefuLexiconCategoryController@findById', 'perms'=> 'kefu:lexicon:category:edit']);
                Route::put('update', ['uses' => 'KefuLexiconCategoryController@update', 'perms'=> 'kefu:lexicon:category:update'])->name("kefuLexiconCategoryUpdate");
                Route::delete('delete/{ids}', ['uses' => 'KefuLexiconCategoryController@delete', 'perms'=> 'kefu:lexicon:category:delete']);
            });
        });
    });
});
