<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware kiểm tra vai trò (role) của người dùng trước khi cho phép truy cập route.
 *
 * Cách dùng trong route:
 * - CheckRole::class.':admin'                 -> chỉ Quản trị viên hệ thống (admin)
 * - CheckRole::class.':admin,organizer'       -> Quản trị viên (admin) hoặc Ban tổ chức (organizer)
 * - CheckRole::class.':admin,organizer,staff' -> Admin, Ban tổ chức hoặc CTV điểm danh (staff)
 */
class CheckRole
{
    /**
     * Xử lý request đi qua middleware phân quyền.
     *
     * @param  string  ...$roles  Danh sách vai trò được phép truy cập
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Lấy thông tin người dùng hiện tại từ session đăng nhập
        $user = $request->user();

        // Chọn thông báo lỗi 403 phù hợp theo phạm vi quyền yêu cầu
        if ($roles === ['admin']) {
            $message = 'Chỉ quản trị viên hệ thống mới có quyền truy cập trang này.';
        } elseif (! in_array('staff', $roles, true)) {
            $message = 'Chỉ quản trị viên hoặc ban tổ chức mới có quyền truy cập trang này.';
        } else {
            $message = 'Chỉ quản trị viên, ban tổ chức hoặc cộng tác viên điểm danh mới có quyền truy cập trang này.';
        }

        // Từ chối truy cập (HTTP 403) nếu chưa đăng nhập hoặc vai trò không nằm trong danh sách cho phép
        abort_unless($user && in_array($user->role, $roles, true), 403, $message);

        // Hợp lệ: cho phép request đi tiếp tới controller xử lý
        return $next($request);
    }
}
