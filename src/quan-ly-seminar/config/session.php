<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Trình lưu trữ phiên làm việc mặc định (Session Driver)
    |--------------------------------------------------------------------------
    |
    | Quy định nơi lưu dữ liệu phiên đăng nhập (mặc định dùng bảng `sessions`
    | trong CSDL để hỗ trợ khóa tài khoản & thu hồi phiên ngay lập tức).
    |
    | Hỗ trợ: "file", "cookie", "database", "memcached",
    |         "redis", "dynamodb", "array"
    |
    */

    'driver' => env('SESSION_DRIVER', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Thời hạn phiên làm việc (Session Lifetime)
    |--------------------------------------------------------------------------
    |
    | Số phút phiên được phép duy trì khi không có thao tác (mặc định 120 phút).
    | Nếu bật `expire_on_close`, phiên sẽ tự kết thúc ngay khi đóng trình duyệt.
    |
    */

    'lifetime' => (int) env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    /*
    |--------------------------------------------------------------------------
    | Mã hóa dữ liệu phiên (Session Encryption)
    |--------------------------------------------------------------------------
    |
    | Nếu bật `true`, toàn bộ dữ liệu trong session được Laravel mã hóa trước khi lưu.
    |
    */

    'encrypt' => env('SESSION_ENCRYPT', false),

    /*
    |--------------------------------------------------------------------------
    | Thư mục lưu file Session (khi dùng driver `file`)
    |--------------------------------------------------------------------------
    |
    | Đường dẫn lưu trữ các tệp phiên làm việc trên ổ đĩa.
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Kết nối CSDL cho Session
    |--------------------------------------------------------------------------
    |
    | Tên kết nối CSDL/Redis riêng dùng để lưu session (bỏ trống = dùng mặc định).
    |
    */

    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Tên bảng CSDL lưu Session
    |--------------------------------------------------------------------------
    |
    | Tên bảng chứa dữ liệu phiên khi dùng driver `database` (mặc định: `sessions`).
    |
    */

    'table' => env('SESSION_TABLE', 'sessions'),

    /*
    |--------------------------------------------------------------------------
    | Kho Cache cho Session
    |--------------------------------------------------------------------------
    |
    | Kho lưu cache chỉ định nếu dùng driver dựa trên cache (memcached, redis...).
    |
    */

    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Tỷ lệ dọn dẹp phiên hết hạn (Session Sweeping Lottery)
    |--------------------------------------------------------------------------
    |
    | Xác suất chạy thu gom các phiên đã hết hạn trên mỗi request (mặc định 2/100 = 2%).
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Tên Cookie phiên (Session Cookie Name)
    |--------------------------------------------------------------------------
    |
    | Tên cookie định danh phiên làm việc lưu ở trình duyệt người dùng.
    |
    */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug((string) env('APP_NAME', 'laravel')).'-session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Đường dẫn & Tên miền áp dụng Cookie
    |--------------------------------------------------------------------------
    |
    | Phạm vi path và domain được phép gửi kèm cookie phiên.
    |
    */

    'path' => env('SESSION_PATH', '/'),

    'domain' => env('SESSION_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Chỉ gửi Cookie qua HTTPS (HTTPS Only Cookies)
    |--------------------------------------------------------------------------
    |
    | Khi bật `true`, cookie phiên chỉ được gửi qua kết nối HTTPS mã hóa.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | Chặn JavaScript đọc Cookie (HTTP Access Only)
    |--------------------------------------------------------------------------
    |
    | Bật `true` để ngăn mã JS phía trình duyệt truy cập cookie phiên (chống XSS).
    |
    */

    'http_only' => env('SESSION_HTTP_ONLY', true),

    /*
    |--------------------------------------------------------------------------
    | Chính sách Same-Site Cookies
    |--------------------------------------------------------------------------
    |
    | Kiểm soát hành vi gửi cookie giữa các trang web khác nguồn để phòng chống CSRF.
    | Hỗ trợ: "lax", "strict", "none", null
    |
    */

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    /*
    |--------------------------------------------------------------------------
    | Partitioned Cookies
    |--------------------------------------------------------------------------
    |
    | Gắn cookie theo trang web cấp cao nhất trong ngữ cảnh nhúng chéo nguồn.
    |
    */

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

    /*
    |--------------------------------------------------------------------------
    | Chuẩn tuần tự hóa dữ liệu phiên (Session Serialization)
    |--------------------------------------------------------------------------
    |
    | Mặc định dùng `json` để bảo mật cao, tránh rủi ro gadget chain khi lưu object PHP.
    | Hỗ trợ: "json", "php"
    |
    */

    'serialization' => 'json',

];
