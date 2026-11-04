<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $guarded = [];

    protected $casts = ['checked_in_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seminar()
    {
        return $this->belongsTo(Seminar::class);
    }

    public function isCheckedIn(): bool
    {
        return $this->checked_in_at !== null;
    }

    public function checkIn(): void
    {
        $this->update([
            'checked_in_at' => now(),
            'status' => 'attended',
        ]);
    }

    public function undoCheckIn(): void
    {
        $this->update([
            'checked_in_at' => null,
            'status' => 'registered',
        ]);
    }
}
