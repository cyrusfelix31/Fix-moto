<?php

return [

    'default' => env('MAIL_MAILER', 'smtp'),

    'mailers' => [

        'smtp' => [

            'transport' => 'smtp',

            'scheme' => env('MAIL_SCHEME', 'smtp'),

            'url' => env('MAIL_URL'),

            'host' => env(
                'MAIL_HOST',
                'smtp.gmail.com'
            ),

            'port' => env('MAIL_PORT', 587),

            'username' => trim(
                (string) env('MAIL_USERNAME', '')
            ),

            'password' => preg_replace(
                '/\s+/',
                '',
                (string) env('MAIL_PASSWORD', '')
            ),

            'auto_tls' => true,

            'require_tls' => true,

            'timeout' => 30,

            'local_domain' => env(
                'MAIL_EHLO_DOMAIN',
                parse_url(
                    (string) env(
                        'APP_URL',
                        'http://localhost'
                    ),
                    PHP_URL_HOST
                )
            ),

        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

    ],

    'from' => [

        'address' => env(
            'MAIL_FROM_ADDRESS',
            'hello@example.com'
        ),

        'name' => env(
            'MAIL_FROM_NAME',
            'FixMoto'
        ),

    ],

];