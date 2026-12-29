<?php

use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

/**
 * Tệp khởi tạo nhân ứng dụng Laravel 13:
 * - Nạp hệ thống route web và lịch chạy lệnh console
 * - Đăng ký middleware toàn cục kiểm tra tài khoản bị khóa
 * - Cấu hình trả lỗi JSON tự động cho các endpoint `/api/*`
 */
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up', // Endpoint kiểm tra tình trạng sống của ứng dụng
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Gắn middleware kiểm tra khóa tài khoản vào mọi request thuộc nhóm web
        $middleware->web(append: [
            EnsureUserIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Tự động trả về JSON khi lỗi xảy ra trên API hoặc client yêu cầu Accept: application/json
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
