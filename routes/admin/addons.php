<?php

Route::group(['prefix' => 'addons', 'middleware' => 'admin'], function () {
    Route::get('lists', ['uses' => 'AddonsController@lists', 'perms' => 'addons']);
    Route::get('getPermsByRoleId/{roleId}', [
        'uses' => 'AddonsController@getPermsByRoleId',
        'perms' => 'role:addons',
    ]);
    Route::post('savePermsByRoleId', [
        'uses' => 'AddonsController@savePermsByRoleId',
        'perms' => 'role:addons',
    ]);
});
