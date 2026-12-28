<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Tên ứng dụng (Application Name)
    |--------------------------------------------------------------------------
    |
    | Giá trị này là tên hệ thống hiển thị trong thông báo, tiêu đề email
    | hoặc các thành phần giao diện cần gắn tên ứng dụng.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Môi trường vận hành (Application Environment)
    |--------------------------------------------------------------------------
    |
    | Xác định môi trường hiện tại mà ứng dụng đang chạy (local, staging,
    | production...), được cấu hình trực tiếp trong tệp `.env`.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Chế độ gỡ lỗi (Application Debug Mode)
    |--------------------------------------------------------------------------
    |
    | Khi bật `true`, hệ thống sẽ hiển thị chi tiết lỗi và stack trace mỗi
    | khi phát sinh ngoại lệ. Khi chạy thực tế (production) nên tắt `false`.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Đường dẫn gốc ứng dụng (Application URL)
    |--------------------------------------------------------------------------
    |
    | URL gốc dùng để Artisan CLI và trình gửi mail tạo liên kết chính xác.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Múi giờ mặc định (Application Timezone)
    |--------------------------------------------------------------------------
    |
    | Quy định múi giờ mặc định cho toàn bộ hàm ngày giờ PHP / Carbon.
    | Dự án sử dụng `Asia/Ho_Chi_Minh` (giờ Việt Nam GMT+7).
    |
    */

    'timezone' => env('APP_TIMEZONE', 'Asia/Ho_Chi_Minh'),

    /*
    |--------------------------------------------------------------------------
    | Cấu hình ngôn ngữ (Locale Configuration)
    |--------------------------------------------------------------------------
    |
    | Thiết lập ngôn ngữ mặc định, ngôn ngữ dự phòng và ngôn ngữ sinh dữ liệu
    | giả lập (Faker) cho toàn hệ thống.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Khóa mã hóa ứng dụng (Encryption Key)
    |--------------------------------------------------------------------------
    |
    | Chuỗi khóa bảo mật dài 32 ký tự dùng cho dịch vụ mã hóa của Laravel
    | (cookie, session, mật khẩu khôi phục). Khởi tạo bằng `php artisan key:generate`.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Cơ chế chế độ bảo trì (Maintenance Mode Driver)
    |--------------------------------------------------------------------------
    |
    | Quy định nơi lưu trạng thái bảo trì khi chạy `php artisan down`.
    | Hỗ trợ các driver: "file", "cache", "array".
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
