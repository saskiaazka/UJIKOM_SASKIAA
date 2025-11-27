<?php

return [

    'defaults' => [
        'guard' => 'admin', // UBAH dari 'web' ke 'admin'
        'passwords' => 'admins', // UBAH dari 'users' ke 'admins'
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'admins', // UBAH dari 'users' ke 'admins'
        ],

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    'providers' => [
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],
    ],

    'passwords' => [
        // HAPUS atau COMMENT block 'users' ini
        // 'users' => [
        //     'provider' => 'users',
        //     'table' => 'password_reset_tokens',
        //     'expire' => 60,
        //     'throttle' => 60,
        // ],

        'admins' => [
            'provider' => 'admins',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
