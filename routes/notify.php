<?php

Route::group([ 'namespace' => 'Notify', 'prefix' => 'notify'], function () {
    // 充值回调
    Route::any('charge/{channelId}', 'ChargeController@notify');
});
