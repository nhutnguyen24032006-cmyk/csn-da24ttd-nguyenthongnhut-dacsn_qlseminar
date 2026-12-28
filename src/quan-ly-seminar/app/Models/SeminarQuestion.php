<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model đại diện cho bảng `seminar_questions` (Câu hỏi Q&A gửi cho diễn giả).
 */
class SeminarQuestion extends Model
{
    protected $guarded = [];

    /** Ép kiểu thời điểm trả lời và số lượt bình chọn. */
    protected $casts = [
        'answered_at' => 'datetime',
        'upvotes' => 'integer',
    ];

    /** Buổi seminar chứa câu hỏi này. */
    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class);
    }

    /** Người đặt câu hỏi. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
