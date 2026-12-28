<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/**
 * Controller quản lý tài khoản người dùng & phân quyền cho Ban tổ chức:
 * - Tra cứu, lọc theo vai trò (Admin / Staff / User) và trạng thái hoạt động
 * - Xem chi tiết lịch sử tham dự seminar & tổng ĐRL của từng tài khoản
 * - Phân quyền (user / staff / admin) và khóa / mở khóa tài khoản
 */
class UserController extends Controller
{
    /**
     * Hiển thị danh sách người dùng kèm thanh thống kê vai trò và bộ lọc tìm kiếm.
     */
    public function index(Request $request): View
    {
        // Gộp toàn bộ thống kê tài khoản theo vai trò và trạng thái thành 1 câu truy vấn duy nhất
        $userKpi = User::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admins,
            SUM(CASE WHEN role = 'organizer' THEN 1 ELSE 0 END) as organizers,
            SUM(CASE WHEN role = 'staff' THEN 1 ELSE 0 END) as staff,
            SUM(CASE WHEN role = 'user' THEN 1 ELSE 0 END) as students,
            SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as locked
        ")->first();

        $stats = [
            'total' => (int) ($userKpi->total ?? 0),
            'admins' => (int) ($userKpi->admins ?? 0),
            'organizers' => (int) ($userKpi->organizers ?? 0),
            'staff' => (int) ($userKpi->staff ?? 0),
            'students' => (int) ($userKpi->students ?? 0),
            'locked' => (int) ($userKpi->locked ?? 0),
        ];

        // Đếm số lượt đăng ký và số buổi đã điểm danh của mỗi người dùng
        $query = User::withCount([
            'registrations',
            'registrations as attended_count' => fn ($q) => $q->whereNotNull('checked_in_at'),
        ]);

        // Tìm theo họ tên, email, MSSV/CB hoặc số điện thoại
        if ($search = $request->filled('q') ? trim((string) $request->input('q')) : null) {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Lọc theo vai trò
        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        // Lọc theo trạng thái tài khoản (đang hoạt động / đã khóa)
        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'locked') {
                $query->where('is_active', false);
            }
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Xem hồ sơ chi tiết, lịch sử tham dự seminar và Điểm rèn luyện của một người dùng.
     */
    public function show(User $user): View
    {
        $user->loadCount([
            'registrations',
            'registrations as attended_count' => fn ($q) => $q->whereNotNull('checked_in_at'),
        ]);

        $registrations = $user->registrations()
            ->with(['seminar.category'])
            ->latest()
            ->get();

        // Cộng tổng ĐRL từ các seminar đã được điểm danh
        $totalPoints = (int) $registrations
            ->filter(fn ($reg): bool => $reg->isCheckedIn())
            ->sum(fn ($reg): int => (int) ($reg->seminar->training_points ?? 0));

        $officialCount = $registrations
            ->filter(fn ($reg): bool => ! $reg->isWaitlisted() && ! $reg->isPendingApproval())
            ->count();

        $attendanceRate = $officialCount > 0
            ? round(($user->attended_count / $officialCount) * 100, 1)
            : 0.0;

        return view('admin.users.show', compact('user', 'registrations', 'totalPoints', 'attendanceRate'));
    }

    /**
     * Thay đổi vai trò tài khoản giữa Sinh viên (user), CTV (staff), Ban tổ chức (organizer) và Quản trị viên (admin).
     */
    public function toggleRole(Request $request, User $user): RedirectResponse
    {
        // Chặn tự hạ quyền của chính tài khoản đang đăng nhập
        if ($user->id === Auth::id()) {
            return back()->with('err', 'Bạn không thể tự thay đổi quyền quản trị của chính mình.');
        }

        $requestedRole = $request->input('role');
        if ($requestedRole && in_array($requestedRole, ['user', 'staff', 'organizer', 'admin'], true)) {
            $newRole = $requestedRole;
        } else {
            $newRole = $user->role === 'admin' ? 'user' : 'admin';
        }

        $user->update(['role' => $newRole]);

        $labels = [
            'admin' => 'Quản trị viên (Admin)',
            'organizer' => 'Ban tổ chức',
            'staff' => 'Cộng tác viên điểm danh',
            'user' => 'Sinh viên / Người tham dự',
        ];
        $label = $labels[$newRole] ?? $newRole;

        ActivityLog::record('user.role', "Đã đổi vai trò của {$user->name} thành: {$label}", $user);

        return back()->with('ok', "Đã cập nhật vai trò của {$user->name} thành: {$label}.");
    }

    /**
     * Khóa hoặc mở khóa tài khoản người dùng (xóa ngay session đang đăng nhập khi khóa).
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        // Chặn tự khóa tài khoản của chính mình
        if ($user->id === Auth::id()) {
            return back()->with('err', 'Bạn không thể tự khóa tài khoản của chính mình.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        // Nếu vừa chuyển sang trạng thái khóa -> xóa hết session đang tồn tại trong CSDL của user này
        if (! $user->is_active && Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        $msg = $user->is_active
            ? "Đã mở khóa tài khoản cho {$user->name}."
            : "Đã khóa tài khoản của {$user->name}.";

        ActivityLog::record('user.status', $msg, $user);

        return back()->with('ok', $msg);
    }
}
