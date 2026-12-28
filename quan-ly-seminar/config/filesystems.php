<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Đĩa lưu trữ mặc định (Default Filesystem Disk)
    |--------------------------------------------------------------------------
    |
    | Xác định ổ lưu trữ mặc định của Laravel khi thao tác tệp qua Storage.
    | Các tệp công khai của seminar (banner, tài liệu) dùng riêng disk `public`.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Cấu hình các đĩa lưu trữ (Filesystem Disks)
    |--------------------------------------------------------------------------
    |
    | Khai báo thư mục lưu nội bộ (`local`), thư mục công khai qua URL (`public`)
    | và lưu trữ đám mây AWS S3.
    |
    | Hỗ trợ driver: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Liên kết tượng trưng (Symbolic Links)
    |--------------------------------------------------------------------------
    |
    | Ánh xạ được tạo khi chạy lệnh `php artisan storage:link` để `public/storage`
    | trỏ tới `storage/app/public` giúp trình duyệt tải được banner & tài liệu.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
