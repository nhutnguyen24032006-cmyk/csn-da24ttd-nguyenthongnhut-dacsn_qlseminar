<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model đại diện cho bảng `categories` (Chủ đề chuyên môn của seminar).
 */
class Category extends Model
{
    /** Cho phép gán hàng loạt các trường tên chủ đề. */
    protected $guarded = [];

    /** Danh sách các buổi seminar thuộc chủ đề này. */
    public function seminars(): HasMany
    {
        return $this->hasMany(Seminar::class);
    }
}
