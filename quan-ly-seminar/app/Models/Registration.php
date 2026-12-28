<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

/**
 * Model đại diện cho bảng `registrations` (Vé đăng ký, hàng chờ và lịch sử điểm danh).
 */
class Registration extends Model
{
    protected $guarded = [];

    /** Ép kiểu các mốc thời gian điểm danh vào/ra và nhắc lịch. */
    protected $casts = [
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
    ];

    /** Tự động xóa cache thống kê Hero mỗi khi lượt đăng ký thay đổi. */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('seminarhub.hero_stats'));
        static::deleted(fn () => Cache::forget('seminarhub.hero_stats'));
    }

    /** Sinh viên / người tham dự sở hữu lượt đăng ký. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Buổi seminar được đăng ký. */
    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class);
    }

    /** Kiểm tra đã điểm danh vào hội trường hay chưa. */
    public function isCheckedIn(): bool
    {
        return $this->checked_in_at !== null;
    }

    /** Kiểm tra đã xác nhận giờ ra (check-out) hay chưa. */
    public function isCheckedOut(): bool
    {
        return $this->checked_out_at !== null;
    }

    /** Kiểm tra có đang ở trạng thái danh sách chờ (waitlist). */
    public function isWaitlisted(): bool
    {
        return $this->status === 'waitlist';
    }

    /** Kiểm tra có đang chờ Ban tổ chức phê duyệt. */
    public function isPendingApproval(): bool
    {
        return $this->status === 'pending';
    }

    /** Đánh dấu đã điểm danh vào (check-in) và chuyển trạng thái thành `attended`. */
    public function checkIn(): void
    {
        $this->update([
            'checked_in_at' => now(),
            'status' => 'attended',
        ]);
    }

    /** Ghi nhận thời điểm kết thúc / rời khỏi hội trường (check-out). */
    public function checkOut(): void
    {
        $this->update([
            'checked_out_at' => now(),
        ]);
    }

    /** Hoàn tác điểm danh: xóa dấu giờ vào/ra và trả trạng thái về `registered`. */
    public function undoCheckIn(): void
    {
        $this->update([
            'checked_in_at' => null,
            'checked_out_at' => null,
            'status' => 'registered',
        ]);
    }
}
