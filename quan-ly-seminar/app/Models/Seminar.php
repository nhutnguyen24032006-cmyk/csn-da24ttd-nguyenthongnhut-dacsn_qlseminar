<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
    protected $guarded = [];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'register_until' => 'datetime'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getSeatsLeftAttribute(): int
    {
        $used = $this->registrations_count ?? $this->registrations()->count();

        return max(0, $this->capacity - $used);
    }

    public function isFull(): bool
    {
        return $this->seats_left <= 0;
    }

    public function isOpen(): bool
    {
        return $this->status === 'open' && now()->lt($this->register_until) && ! $this->isFull();
    }

    public function isEnded(): bool
    {
        return now()->gte($this->ends_at);
    }

    public function isUpcoming(): bool
    {
        return now()->lt($this->starts_at);
    }

    public function isHappening(): bool
    {
        return now()->gte($this->starts_at) && now()->lte($this->ends_at);
    }

    public function checkedInCount(): int
    {
        return $this->registrations()->whereNotNull('checked_in_at')->count();
    }

    public function attendanceRate(): int
    {
        $total = $this->registrations_count ?? $this->registrations()->count();
        if ($total === 0) {
            return 0;
        }

        return (int) round(($this->checkedInCount() / $total) * 100);
    }
}
