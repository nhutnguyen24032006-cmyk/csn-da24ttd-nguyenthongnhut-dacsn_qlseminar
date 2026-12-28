<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trình gửi Mail mặc định (Default Mailer)
    |--------------------------------------------------------------------------
    |
    | Chỉ định cấu hình gửi email mặc định (trong môi trường phát triển dùng
    | `log` để ghi nội dung email ra file log, hoặc `smtp` khi gửi mail thật).
    |
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Cấu hình các Mailer (Mailer Configurations)
    |--------------------------------------------------------------------------
    |
    | Khai báo thông số máy chủ gửi thư (SMTP, SES, Resend, Sendmail, Log, Array...).
    |
    | Hỗ trợ: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |         "postmark", "resend", "log", "array",
    |         "failover", "roundrobin"
    |
    */

    'mailers' => [

        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'resend' => [
            'transport' => 'resend',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
            'retry_after' => 60,
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
            'retry_after' => 60,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Địa chỉ người gửi mặc định (Global "From" Address)
    |--------------------------------------------------------------------------
    |
    | Tên hiển thị và địa chỉ email nguồn dùng chung cho tất cả email gửi từ hệ thống.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Laravel')),
    ],

];
