<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | This option controls the default authentication "guard" and password
    | reset options for your application. You may change these defaults
    | as required, but they're a perfect start for most applications.
    |
    */

    'defaults' => [
        'guard' => 'admin',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Next, you may define every authentication guard for your application.
    | Of course, a great default configuration has been defined for you
    | here which uses session storage and the Eloquent UserEvent provider.
    |
    | All authentication drivers have a UserEvent provider. This defines how the
    | users are actually retrieved out of your database or other storage
    | mechanisms used by this application to persist your UserEvent's data.
    |
    | Supported: "session", "token"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'api' => [
            'driver' => 'jwt',  // 默认是 token
            'provider' => 'api',
        ],
        // 新增admins 模块
        'admin' => [
            'driver' => 'jwt',
            'provider' => 'admin',
        ]

    ],

    /*
    |--------------------------------------------------------------------------
    | UserEvent Providers
    |--------------------------------------------------------------------------
    |
    | All authentication drivers have a UserEvent provider. This defines how the
    | users are actually retrieved out of your database or other storage
    | mechanisms used by this application to persist your UserEvent's data.
    |
    | If you have multiple UserEvent tables or models you may configure multiple
    | sources which represent each model / table. These sources may then
    | be assigned to any extra authentication guards you have defined.
    |
    | Supported: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\User::class,
        ],

        'api' => [
            'driver' => 'eloquent',
            'model' => \App\Models\Member\Member::class,
        ],
        'admin' => [
            'driver' => 'eloquent',
            'model' => \App\Models\Auth\User::class,
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | You may specify multiple password reset configurations if you have more
    | than one UserEvent table or model in the application and you want to have
    | separate password reset settings based on the specific UserEvent types.
    |
    | The expire time is the number of minutes that the reset token should be
    | considered valid. This security feature keeps tokens short-lived so
    | they have less time to be guessed. You may change this as needed.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets',
            'expire' => 60,
        ],
    ],

];
