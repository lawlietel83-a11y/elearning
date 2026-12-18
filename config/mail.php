<?php

return [
    'default' => env('MAIL_MAILER', 'log'),
    'mailers' => [
        'log' => [
            'driver' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],
        'array' => [
            'driver' => 'array',
        ],
    ],
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'noreply@smkn2mojokerto.sch.id'),
        'name' => env('MAIL_FROM_NAME', 'E-Learning SMKN 2 Mojokerto'),
    ],
];
