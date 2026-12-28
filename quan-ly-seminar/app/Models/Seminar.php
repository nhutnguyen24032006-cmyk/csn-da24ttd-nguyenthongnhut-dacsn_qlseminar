<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

/**
 * Model đại diện cho bảng `seminars` (Thông tin buổi hội thảo / chuyên đề).
 */
class Seminar extends Model
{
    protected $guarded = [];

    /** Ép kiểu tự động ngày giờ, số nguyên ĐRL và cờ phê duyệt. */
    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'register_until' => 'datetime',
        'training_points' => 'integer',
        'requires_approval' => 'boolean',
    ];

    /** Tự động xóa cache thống kê Hero mỗi khi dữ liệu seminar thay đổi. */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('seminarhub.hero_stats'));
        static::deleted(fn () => Cache::forget('seminarhub.hero_stats'));
    }

    /** Chủ đề chuyên môn mà seminar trực thuộc. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Toàn bộ lượt đăng ký (gồm chính thức, hàng chờ, chờ duyệt). */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Các lượt đăng ký chính thức (chiếm chỗ ngồi: registered hoặc attended). */
    public function activeRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class)->whereNotIn('status', ['waitlist', 'pending']);
    }

    /** Các lượt đang nằm trong danh sách chờ (waitlist). */
    public function waitlistedRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class)->where('status', 'waitlist');
    }

    /** Danh sách đánh giá sao và góp ý sau buổi seminar. */
    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    /** Danh sách câu hỏi Q&A gửi cho diễn giả. */
    public function questions(): HasMany
    {
        return $this->hasMany(SeminarQuestion::class);
    }

    /** Người tạo buổi seminar (Admin). */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Thuộc tính ảo `seats_left`: tính số chỗ trống còn lại (ưu tiên `registrations_count` nếu đã loadCount). */
    public function getSeatsLeftAttribute(): int
    {
        $used = $this->registrations_count ?? $this->activeRegistrations()->count();

        return max(0, $this->capacity - $used);
    }

    /** Kiểm tra seminar đã hết chỗ chính thức hay chưa. */
    public function isFull(): bool
    {
        return $this->seats_left <= 0;
    }

    /** Kiểm tra seminar có đang ở trạng thái Bản nháp (draft) hay không. */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /** Kiểm tra seminar có đang mở cho phép đăng ký trực tiếp (công bố, còn hạn và còn chỗ). */
    public function isOpen(): bool
    {
        return $this->status === 'open' && now()->lt($this->register_until) && ! $this->isFull();
    }

    /** Kiểm tra seminar còn trong thời hạn nhận đăng ký (bao gồm cả vào danh sách chờ khi đầy). */
    public function canAcceptRegistrationOrWaitlist(): bool
    {
        return $this->status === 'open' && now()->lt($this->register_until);
    }

    /** Kiểm tra buổi seminar đã kết thúc hay chưa. */
    public function isEnded(): bool
    {
        return now()->gte($this->ends_at);
    }

    /** Kiểm tra buổi seminar có còn sắp diễn ra hay không. */
    public function isUpcoming(): bool
    {
        return now()->lt($this->starts_at);
    }

    /** Kiểm tra buổi seminar đang diễn ra ở thời điểm hiện tại. */
    public function isHappening(): bool
    {
        return now()->gte($this->starts_at) && now()->lte($this->ends_at);
    }

    /** Đếm số người đã điểm danh (ưu tiên dùng `checked_in_count` nếu đã loadCount). */
    public function checkedInCount(): int
    {
        if (array_key_exists('checked_in_count', $this->attributes) && $this->attributes['checked_in_count'] !== null) {
            return (int) $this->attributes['checked_in_count'];
        }

        return $this->registrations()->whereNotNull('checked_in_at')->count();
    }

    /** Tính tỷ lệ điểm danh (%) trên tổng số người đăng ký chính thức. */
    public function attendanceRate(): int
    {
        $total = $this->registrations_count ?? $this->activeRegistrations()->count();
        if ($total === 0) {
            return 0;
        }

        return (int) round(($this->checkedInCount() / $total) * 100);
    }

    /** Tính điểm đánh giá trung bình (ưu tiên dùng `feedbacks_avg_rating` nếu đã loadAvg). */
    public function averageRating(): float
    {
        if (array_key_exists('feedbacks_avg_rating', $this->attributes)) {
            return round((float) ($this->attributes['feedbacks_avg_rating'] ?? 0), 1);
        }

        return round((float) ($this->feedbacks()->avg('rating') ?? 0), 1);
    }

    /**
     * Kiểm tra mã sinh viên có khớp với điều kiện giới hạn đối tượng (`target_cohort`) hay không.
     * Ví dụ: `target_cohort = "110124, DA24"` -> chấp nhận MSSV bắt đầu bằng `110124` hoặc `DA24`.
     */
    public function matchesTargetCohort(?string $studentCode): bool
    {
        // Không cấu hình giới hạn -> cho phép mọi sinh viên đăng ký
        if (! $this->target_cohort || trim($this->target_cohort) === '') {
            return true;
        }

        // Yêu cầu phải có MSSV/mã lớp mới đối chiếu được
        $code = strtoupper(trim((string) $studentCode));
        if ($code === '') {
            return false;
        }

        // Tách danh sách tiền tố cách nhau bởi dấu phẩy và kiểm tra khớp tiền tố
        $prefixes = array_filter(array_map('trim', explode(',', strtoupper($this->target_cohort))));
        foreach ($prefixes as $prefix) {
            if (str_starts_with($code, $prefix)) {
                return true;
            }
        }

        return false;
    }
}
