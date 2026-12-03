<?php

return [
    'name' => '客服',
    "desc"=> "客服",

    // 当前模块注册到公共 WebSocket 的业务频道。
    'socket' => [
        'channel' => 'kefu',
        'handler' => \Modules\Kefu\Services\WebSocketService::class,
    ],
];
