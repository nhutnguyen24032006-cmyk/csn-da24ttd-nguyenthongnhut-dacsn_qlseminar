<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware tự động kiểm tra trạng thái hoạt động của tài khoản trên mọi request web.
 * Nếu Quản trị viên đã khóa tài khoản (is_active = false), hệ thống buộc đăng xuất ngay.
 */
class EnsureUserIsActive
{
    /**
     * Kiểm tra trạng thái tài khoản đang đăng nhập trước khi xử lý request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Lấy user đang đăng nhập hiện tại (nếu có)
        $user = $request->user();

        // Nếu tài khoản tồn tại và đã bị khóa -> buộc đăng xuất và hủy session
        if ($user && $user->is_active === false) {
            Auth::logout();                           // Đăng xuất khỏi Guard hiện tại
            $request->session()->invalidate();        // Xóa sạch toàn bộ dữ liệu session cũ
            $request->session()->regenerateToken();   // Cấp lại CSRF token mới

            // Đưa người dùng về trang đăng nhập kèm thông báo lý do bị khóa
            return redirect()->route('login')
                ->withErrors(['email' => 'Tài khoản của bạn đã bị khóa bởi quản trị viên.']);
        }

        // Tài khoản hợp lệ (hoặc là khách): cho phép đi tiếp
        return $next($request);
    }
}
