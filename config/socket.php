<?php

return [
    // 服务标识：用于生成 Gateway、BusinessWorker、Register 进程名称，多套部署时必须保持唯一。
    'server_name' => env('SOCKET_SERVER_NAME', 'Socket'),

    // WebSocket 对外服务端口：前端连接使用，单服务器部署时只需要对公网开放该端口。
    'port' => env('SOCKET_PORT', 9502),

    // Register 注册服务端口：Gateway 和 BusinessWorker 内部注册通信使用，单服务器部署时不要对公网开放。
    'register_port' => env('SOCKET_REGISTER_PORT', 9501),

    // Gateway 内部通信起始端口：会按 Gateway 进程数依次占用端口，例如 9000、9001。
    'start_port' => env('SOCKET_START_PORT', 9000),

    // 内网 IP：单服务器部署使用 127.0.0.1；多服务器部署需要改成当前服务器真实内网 IP。
    'intranet_ip' => env('SOCKET_INTRANET_IP', '127.0.0.1'),

    // Gateway 和 BusinessWorker 进程数，可根据服务器 CPU 和连接量调整。
    'process_count' => env('SOCKET_PROCESS_COUNT', 2),

    // 单条客户端消息最大字节数，避免超大消息占用 Worker 内存。
    'max_message_bytes' => env('SOCKET_MAX_MESSAGE_BYTES', 1048576),

    // 客户端身份与 JWT 角色的对应关系。UID 只能由已签名的 sub 生成。
    'identities' => [
        'member' => [
            'role' => 'api',
            'id_field' => 'req_member_id',
            'uid_prefix' => 'member',
        ],
        'kefu' => [
            'role' => 'ser_kefu',
            'id_field' => 'req_kefu_id',
            'uid_prefix' => 'kefu',
        ],
    ],

    // 业务频道处理器由各业务模块注册，例如 kefu、private。
    'channels' => [
        'system' => \App\GatewayWorker\SystemSocketChannelHandler::class,
    ],
];
