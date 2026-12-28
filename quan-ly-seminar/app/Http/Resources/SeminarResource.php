<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Eloquent API Resource chuẩn hóa dữ liệu JSON công khai của buổi Seminar.
 */
class SeminarResource extends JsonResource
{
    /**
     * Chuyển đổi bản ghi Seminar thành mảng JSON công khai, loại bỏ các trường quản trị nội bộ.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'speaker' => $this->speaker,
            'speaker_bio' => $this->speaker_bio,
            'location' => $this->location,
            'meeting_url' => $this->meeting_url,
            'description' => $this->description,
            'agenda' => $this->agenda,
            'starts_at' => $this->starts_at?->toIso8601String(),
            'ends_at' => $this->ends_at?->toIso8601String(),
            'register_until' => $this->register_until?->toIso8601String(),
            'capacity' => $this->capacity,
            'seats_left' => $this->seats_left,
            'training_points' => $this->training_points,
            'target_cohort' => $this->target_cohort,
            'requires_approval' => $this->requires_approval,
            'status' => $this->status,
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ]),
            'average_rating' => $this->averageRating(),
        ];
    }
}
