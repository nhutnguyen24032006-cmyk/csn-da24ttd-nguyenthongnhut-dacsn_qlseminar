<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Bộ nhớ đệm mặc định (Default Cache Store)
    |--------------------------------------------------------------------------
    |
    | Quy định kho lưu cache mặc định khi gọi `Cache::...` mà không chỉ định store.
    | Mặc định lấy từ `CACHE_STORE` (CSDL `database` hoặc `array` khi chạy test).
    |
    */

    'default' => env('CACHE_STORE', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Danh sách kho lưu Cache (Cache Stores)
    |--------------------------------------------------------------------------
    |
    | Cấu hình chi tiết cho từng driver lưu trữ cache mà hệ thống hỗ trợ.
    |
    | Hỗ trợ: "array", "database", "file", "memcached",
    |         "redis", "dynamodb", "storage", "octane",
    |         "session", "failover", "null"
    |
    */

    'stores' => [

        'array' => [
            'driver' => 'array',
            'serialize' => false,
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_CACHE_CONNECTION'),
            'table' => env('DB_CACHE_TABLE', 'cache'),
            'lock_connection' => env('DB_CACHE_LOCK_CONNECTION'),
            'lock_table' => env('DB_CACHE_LOCK_TABLE'),
        ],

        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/locks'),
        ],

        'storage' => [
            'driver' => 'storage',
            'disk' => env('CACHE_STORAGE_DISK'),
            'path' => env('CACHE_STORAGE_PATH', 'framework/cache/data'),
        ],

        'memcached' => [
            'driver' => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),
            'sasl' => [
                env('MEMCACHED_USERNAME'),
                env('MEMCACHED_PASSWORD'),
            ],
            'options' => [
                // Memcached::OPT_CONNECT_TIMEOUT => 2000,
            ],
            'servers' => [
                [
                    'host' => env('MEMCACHED_HOST', '127.0.0.1'),
                    'port' => env('MEMCACHED_PORT', 11211),
                    'weight' => 100,
                ],
            ],
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_CACHE_CONNECTION', 'cache'),
            'lock_connection' => env('REDIS_CACHE_LOCK_CONNECTION', 'default'),
        ],

        'dynamodb' => [
            'driver' => 'dynamodb',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'table' => env('DYNAMODB_CACHE_TABLE', 'cache'),
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

        'octane' => [
            'driver' => 'octane',
        ],

        'failover' => [
            'driver' => 'failover',
            'stores' => [
                'database',
                'array',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Tiền tố khóa Cache (Cache Key Prefix)
    |--------------------------------------------------------------------------
    |
    | Gắn tiền tố vào mọi khóa cache để tránh xung đột nếu nhiều ứng dụng
    | dùng chung một CSDL hoặc máy chủ Redis/Memcached.
    |
    */

    'prefix' => env('CACHE_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-cache-'),

    /*
    |--------------------------------------------------------------------------
    | Cho phép giải tuần tự hóa Class PHP (Serializable Classes)
    |--------------------------------------------------------------------------
    |
    | Mặc định đặt `false` để chặn unserialize các class PHP từ cache, phòng ngừa
    | lỗ hổng gadget chain nếu khóa APP_KEY bị lộ.
    |
    */

    'serializable_classes' => false,

];
