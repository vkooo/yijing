<?php

Route::middleware("admin")
    ->prefix("log")->group(function () {
    Route::get('userAction/lists', ['uses' => 'Log\UserActionController@lists', 'perms' => 'log:userAction']);
});
