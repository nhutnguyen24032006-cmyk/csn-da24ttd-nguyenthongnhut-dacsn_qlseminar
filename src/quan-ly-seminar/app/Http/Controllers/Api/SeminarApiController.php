<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SeminarResource;
use App\Models\Seminar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Public REST API Controller trả dữ liệu JSON danh sách và chi tiết seminar công khai.
 */
class SeminarApiController extends Controller
{
    /**
     * Trả về danh sách các buổi seminar công khai (phân trang 15 buổi/trang, lọc tùy chọn theo `category_id`).
     */
    public function index(Request $request): JsonResponse
    {
        $seminars = Seminar::with('category:id,name')
            ->withCount(['registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending'])])
            ->withAvg('feedbacks', 'rating')
            ->where('status', '!=', 'draft')
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->input('category_id')))
            ->orderBy('starts_at')
            ->paginate(15);

        return SeminarResource::collection($seminars)->response();
    }

    /**
     * Trả về thông tin JSON chi tiết của một buổi seminar công khai.
     */
    public function show(Seminar $seminar): JsonResponse
    {
        // Không trả dữ liệu qua API cho các buổi đang là Bản nháp
        abort_if($seminar->isDraft(), 404);

        $seminar->load('category:id,name')
            ->loadCount([
                'registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending']),
                'feedbacks',
            ])
            ->loadAvg('feedbacks', 'rating');

        return (new SeminarResource($seminar))->response();
    }
}
