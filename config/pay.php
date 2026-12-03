<?php


return [
    "wechat"=> [
        'mode'     => env('WECHAT_PAYMENT_MODE', ""),
        'appid'       =>  env('WECHAT_APP_APPID', 'your-app-id'), // APP APPID
        'app_id'      =>  env('WECHAT_OFFICIAL_ACCOUNT_APPID', 'your-app-id'), // 公众号 APPID
        'miniapp_id'  => env('WECHAT_MINI_APPID', ''), // 小程序 APPID
        'mch_id'      => env('WECHAT_PAYMENT_MCH_ID', 'your-mch-id'),
        'key'         => env('WECHAT_PAYMENT_KEY', 'key-for-signature'),
        'mch_secret_key' => env('WECHAT_PAYMENT_API_V3_KEY', ''),
        'notify_url'  => '',
        'cert_client' => env('WECHAT_PAYMENT_CERT_PATH', ''), // optional, 退款，红包等情况时需要用到
        'cert_key'    => env('WECHAT_PAYMENT_KEY_PATH', ''),// optional, 退款，红包等情况时需要用到
        'log' => [ // optional
            'file'  => './logs/wechat.log',
            'level' => 'debug', // 建议生产环境等级调整为 info，开发环境为 debug
            'type'  => 'single', // optional, 可选 daily.
            'max_file' => 30, // optional, 当 type 为 daily 时有效，默认 30 天
        ],
        'http' => [ // optional
            'timeout' => 5.0,
            'connect_timeout' => 5.0,
            // 更多配置项请参考 [Guzzle](https://guzzle-cn.readthedocs.io/zh_CN/latest/request-options.html)
        ],
    ],
    'alipay' => [
        'mode'     => env('ALIPAY_PAYMENT_MODE', ""),
        'sign_mode'      => env('ALIPAY_SIGN_MODE', "PUBLIC_KEY"),
        'app_id'         => env('ALIPAY_APPID', false),
        'notify_url'     => '',
        'return_url'     => '',
        'ali_public_key' => env('ALIPAY_PUBLIC_CERT_PATH', false),
        // 使用公钥证书模式，请配置下面两个参数，同时修改ali_public_key为以.crt结尾的支付宝公钥证书路径，如（./cert/alipayCertPublicKey_RSA2.crt）
        'private_key'    => env('ALIPAY_PRIVATE_KEY', false),
        'app_cert_public_key'=> env('ALIPAY_APP_PUBLIC_CERT_PATH', false), //应用公钥证书路径
        'alipay_root_cert'=> env('ALIPAY_ROOT_CERT_PATH', false), // 支付宝根证书路径
        'log' => [ // optional
            'file' => './logs/alipay.log',
            'level' => 'info', // 建议生产环境等级调整为 info，开发环境为 debug
            'type' => 'single', // optional, 可选 daily.
            'max_file' => 30, // optional, 当 type 为 daily 时有效，默认 30 天
        ],
        'http' => [ // optional
            'timeout' => 5.0,
            'connect_timeout' => 5.0,
            // 更多配置项请参考 [Guzzle](https://guzzle-cn.readthedocs.io/zh_CN/latest/request-options.html)
        ],
    ],
];
