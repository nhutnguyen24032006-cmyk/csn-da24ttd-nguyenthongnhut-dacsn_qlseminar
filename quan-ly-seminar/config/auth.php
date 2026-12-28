<?php

use App\Models\User;

return [

    /*
    |--------------------------------------------------------------------------
    | Cấu hình xác thực mặc định (Authentication Defaults)
    |--------------------------------------------------------------------------
    |
    | Khai báo guard xác thực mặc định ("web") và broker khôi phục mật khẩu
    | ("users") cho toàn bộ ứng dụng.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Danh sách Guards xác thực
    |--------------------------------------------------------------------------
    |
    | Định nghĩa cách xác thực người dùng cho từng khu vực. Guard `web` dùng
    | session cookie kết hợp với Eloquent provider `users`.
    |
    | Hỗ trợ: "session"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Nguồn cung cấp người dùng (User Providers)
    |--------------------------------------------------------------------------
    |
    | Xác định cách Laravel truy vấn bản ghi người dùng từ CSDL. Ở đây sử dụng
    | Eloquent Model `App\Models\User`.
    |
    | Hỗ trợ: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        // Có thể chuyển sang truy vấn bảng thuần bằng driver database nếu cần:
        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Đặt lại mật khẩu (Resetting Passwords)
    |--------------------------------------------------------------------------
    |
    | Cấu hình bảng lưu token khôi phục (`password_reset_tokens`), thời gian
    | hết hạn token (60 phút) và thời gian chờ giữa 2 lần yêu cầu gửi mail (60 giây).
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Thời hạn xác nhận lại mật khẩu (Password Confirmation Timeout)
    |--------------------------------------------------------------------------
    |
    | Số giây trước khi hệ thống yêu cầu nhập lại mật khẩu cho các thao tác nhạy cảm
    | (mặc định 10.800 giây = 3 giờ).
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
