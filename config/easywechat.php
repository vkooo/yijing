<?php

$wechat = require __DIR__ . '/wechat.php';

return [
    'defaults' => $wechat['defaults'],
    'official_account' => $wechat['official_account'],
    'mini_app' => $wechat['mini_program'],
    'open_platform' => $wechat['open_platform'],
];
