<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

/**
 * Service Provider chính của ứng dụng: nơi đăng ký binding và khởi tạo các dịch vụ toàn cục.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Đăng ký các dịch vụ vào Service Container trước khi ứng dụng khởi chạy.
     */
    public function register(): void
    {
        //
    }

    /**
     * Khởi chạy các cấu hình dùng chung sau khi toàn bộ dịch vụ đã được nạp.
     */
    public function boot(): void
    {
        // Ngăn ngừa truy vấn N+1 ẩn bằng cách chặn lazy loading ở môi trường phát triển và kiểm thử
        Model::preventLazyLoading(! app()->isProduction());
        // Sử dụng giao diện phân trang Bootstrap 5 đồng bộ với layout
        Paginator::useBootstrapFive();
    }
}
