<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Model đại diện cho bảng `activity_logs` (Nhật ký thao tác quản trị hệ thống).
 */
class ActivityLog extends Model
{
    protected $guarded = [];

    /** Tài khoản quản trị / CTV đã thực hiện hành động. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ghi nhanh một bản ghi nhật ký kèm đối tượng tác động (nếu có) và địa chỉ IP.
     */
    public static function record(string $action, string $description, ?Model $subject = null): self
    {
        return self::create([
            'user_id' => Auth::id(),                            // ID người thực hiện hiện tại
            'action' => $action,                                // Mã hành động (vd: seminar.create)
            'description' => $description,                      // Mô tả chi tiết tiếng Việt
            'subject_type' => $subject ? $subject::class : null, // Tên class Model liên quan
            'subject_id' => $subject?->getKey(),                // Khóa chính của Model liên quan
            'ip_address' => request()?->ip(),                   // Địa chỉ IP yêu cầu
        ]);
    }
}
