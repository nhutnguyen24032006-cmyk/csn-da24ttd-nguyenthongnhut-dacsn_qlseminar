<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Thông tin kết nối dịch vụ bên thứ ba (Third Party Services)
    |--------------------------------------------------------------------------
    |
    | Nơi lưu API key và token tích hợp cho các dịch vụ ngoài như Postmark,
    | Resend, AWS SES và Slack.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
