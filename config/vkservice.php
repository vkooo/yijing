<?php


return [
    'tencent' => [
        'secret_id' => env('TENCENT_CLOUD_SECRET_ID'),
        'secret_key' => env('TENCENT_CLOUD_SECRET_KEY'),
    ],

    'alibaba' => [
        'access_key_id' => env('ALIBABA_CLOUD_ACCESS_KEY_ID'),
        'secret_key' => env('ALIBABA_CLOUD_SECRET_KEY'),
    ],

    # 数据加密key
    'encryption_key' => env('ENCRYPT_KEY'),
];
