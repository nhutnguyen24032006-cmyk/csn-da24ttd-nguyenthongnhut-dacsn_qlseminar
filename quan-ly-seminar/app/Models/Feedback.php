<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model đại diện cho bảng `feedbacks` (Đánh giá sao và góp ý sau buổi seminar).
 */
class Feedback extends Model
{
    /** Chỉ định rõ tên bảng vì số nhiều mặc định của Feedback có thể sai quy tắc tiếng Anh. */
    protected $table = 'feedbacks';

    protected $guarded = [];

    /** Ép số sao đánh giá (1–5) về kiểu số nguyên. */
    protected $casts = [
        'rating' => 'integer',
    ];

    /** Buổi seminar được đánh giá. */
    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class);
    }

    /** Người tham dự gửi đánh giá. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
