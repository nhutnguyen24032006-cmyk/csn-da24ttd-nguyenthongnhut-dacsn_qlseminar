<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model đại diện cho bảng `users` (Sinh viên, CTV điểm danh, Ban tổ chức, Quản trị viên).
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** Các cột được phép gán hàng loạt (Mass Assignment). */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',          // Vai trò: user | staff | organizer | admin
        'student_code',  // Mã số sinh viên / cán bộ
        'phone',         // Số điện thoại liên hệ
        'is_active',     // Trạng thái hoạt động (true = bình thường, false = bị khóa)
    ];

    /** Các trường nhạy cảm tự động ẩn khi chuyển model sang mảng / JSON. */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /** Ép kiểu dữ liệu tự động khi đọc/ghi cột. */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** Danh sách các lượt đăng ký tham dự seminar của người dùng. */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Danh sách các buổi seminar do tài khoản này khởi tạo. */
    public function seminars(): HasMany
    {
        return $this->hasMany(Seminar::class, 'created_by');
    }

    /** Danh sách các bài đánh giá sao đã gửi. */
    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    /** Kiểm tra người dùng có phải Quản trị viên hệ thống (Admin) hay không. */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Kiểm tra người dùng có phải Ban tổ chức (Organizer) hay không. */
    public function isOrganizer(): bool
    {
        return $this->role === 'organizer';
    }

    /** Kiểm tra người dùng có phải Cộng tác viên điểm danh (Staff) hay không. */
    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /** Kiểm tra người dùng có quyền quản lý seminar, duyệt đơn & xem thống kê (Admin hoặc Ban tổ chức). */
    public function canManageSeminars(): bool
    {
        return in_array($this->role, ['admin', 'organizer'], true);
    }

    /** Kiểm tra người dùng có quyền thực hiện điểm danh & quản lý Q&A (Admin, Ban tổ chức hoặc CTV). */
    public function canCheckIn(): bool
    {
        return in_array($this->role, ['admin', 'organizer', 'staff'], true);
    }

    /** Trả về tên tiếng Việt của vai trò để hiển thị đồng bộ trên giao diện. */
    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Quản trị viên (Admin)',
            'organizer' => 'Ban tổ chức',
            'staff' => 'CTV Điểm danh',
            default => 'Sinh viên / Người tham dự',
        };
    }
}
