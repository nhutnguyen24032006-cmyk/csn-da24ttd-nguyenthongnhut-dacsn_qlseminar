<?php

namespace App\Http\Controllers\Seminars;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\SeminarQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Controller xử lý các hoạt động gắn với người tham dự & chứng nhận:
 * - Cấp Giấy chứng nhận tham dự, tra cứu xác thực mã CERT, in Bảng kê ĐRL cá nhân
 * - Gửi đánh giá sao (Feedback) sau buổi seminar
 * - Đặt câu hỏi Q&A, bình chọn (upvote), phản hồi và xóa câu hỏi
 */
class StudentActivityController extends Controller
{
    /**
     * Hiển thị / in Giấy chứng nhận tham dự PDF cho sinh viên đã điểm danh hợp lệ.
     */
    public function certificate(Seminar $seminar): View
    {
        // Lấy lượt đăng ký của người dùng hiện tại tại buổi seminar này
        $registration = $seminar->registrations()
            ->with('user')
            ->where('user_id', Auth::id())
            ->first();

        // Chỉ cấp giấy chứng nhận khi đã có dấu xác nhận điểm danh (checked_in_at)
        abort_unless($registration && $registration->isCheckedIn(), 403, 'Chỉ người tham dự đã điểm danh hợp lệ mới được cấp giấy chứng nhận.');

        return view('certificates.certificate', compact('seminar', 'registration'));
    }

    /**
     * Trang công khai dùng để tra cứu và xác thực tính hợp lệ của mã chứng nhận (vd: CERT-1-00005).
     */
    public function verifyCertificate(Request $request): View
    {
        // Chuẩn hóa chuỗi mã tra cứu về chữ in hoa, bỏ khoảng trắng thừa
        $rawCode = strtoupper(trim((string) $request->query('code', '')));
        $verifiedRegistration = null;
        $lookupPerformed = $rawCode !== '';

        // Kiểm tra đúng cấu trúc CERT-<seminar_id>-<registration_id>
        if ($lookupPerformed && preg_match('/^CERT-(\d+)-0*(\d+)$/', $rawCode, $matches)) {
            $seminarId = (int) $matches[1];
            $regId = (int) $matches[2];

            // Tìm bản ghi đăng ký khớp cặp seminar_id & id kèm thông tin người học và chủ đề
            $candidate = Registration::with(['user', 'seminar.category'])
                ->where('id', $regId)
                ->where('seminar_id', $seminarId)
                ->first();

            // Chỉ xác nhận hợp lệ khi lượt đăng ký đã được điểm danh
            if ($candidate && $candidate->isCheckedIn() && $candidate->user && $candidate->seminar) {
                $verifiedRegistration = $candidate;
            }
        }

        return view('certificates.verify', [
            'code' => $rawCode,
            'lookupPerformed' => $lookupPerformed,
            'verifiedRegistration' => $verifiedRegistration,
        ]);
    }

    /**
     * Xuất Bảng kê minh chứng Điểm rèn luyện (khổ in A4) tổng hợp các seminar đã điểm danh.
     */
    public function transcript(): View
    {
        $user = Auth::user();

        // Lấy danh sách tất cả lượt đã điểm danh của sinh viên, sắp theo ngày diễn ra tăng dần
        $attendedRegistrations = Registration::with(['seminar.category'])
            ->where('user_id', $user->id)
            ->whereNotNull('checked_in_at')
            ->get()
            ->filter(fn (Registration $reg): bool => $reg->seminar !== null)
            ->sortBy(fn (Registration $reg) => $reg->seminar->starts_at)
            ->values();

        // Cộng dồn tổng Điểm rèn luyện từ các buổi đã tham dự
        $totalPoints = (int) $attendedRegistrations->sum(
            fn (Registration $reg): int => (int) ($reg->seminar->training_points ?? 0)
        );

        return view('certificates.transcript', [
            'user' => $user,
            'attendedRegistrations' => $attendedRegistrations,
            'totalPoints' => $totalPoints,
        ]);
    }

    /**
     * Gửi hoặc cập nhật đánh giá sao (1–5) và góp ý sau buổi seminar.
     */
    public function storeFeedback(Request $request, Seminar $seminar): RedirectResponse
    {
        $registration = $seminar->registrations()
            ->where('user_id', Auth::id())
            ->first();

        // Chặn người chưa tham dự hoặc chưa điểm danh gửi đánh giá
        if (! $registration || ! $registration->isCheckedIn()) {
            return back()->with('err', 'Chỉ người tham dự đã điểm danh mới có thể gửi đánh giá cho buổi seminar này.');
        }

        // Validate số sao (1..5) và nội dung nhận xét tùy chọn
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Vui lòng chọn số sao đánh giá.',
            'rating.min' => 'Số sao đánh giá từ 1 đến 5.',
            'rating.max' => 'Số sao đánh giá từ 1 đến 5.',
        ]);

        // Mỗi cặp (seminar_id, user_id) chỉ lưu 1 đánh giá và cho phép cập nhật lại
        Feedback::updateOrCreate(
            [
                'seminar_id' => $seminar->id,
                'user_id' => Auth::id(),
            ],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return back()->with('ok', 'Cảm ơn bạn đã gửi đánh giá và góp ý cho buổi seminar!');
    }

    /**
     * Gửi câu hỏi mới trong mục Hỏi đáp trực tiếp (Q&A) gửi tới diễn giả.
     */
    public function storeQuestion(Request $request, Seminar $seminar): RedirectResponse
    {
        abort_if($seminar->isDraft() && ! Auth::user()?->canCheckIn(), 404);

        if ($seminar->status === 'cancelled') {
            return back()->with('err', 'Buổi seminar đã bị hủy, không thể đặt câu hỏi mới.');
        }

        $validated = $request->validate([
            'question' => 'required|string|max:1000',
        ], [
            'question.required' => 'Vui lòng nhập nội dung câu hỏi.',
        ]);

        SeminarQuestion::create([
            'seminar_id' => $seminar->id,
            'user_id' => Auth::id(),
            'question' => $validated['question'],
        ]);

        return back()->with('ok', 'Đã gửi câu hỏi tới diễn giả!');
    }

    /**
     * Bình chọn (upvote) một câu hỏi Q&A — đảm bảo mỗi người chỉ được vote 1 lần trong CSDL.
     */
    public function upvoteQuestion(Seminar $seminar, SeminarQuestion $question): RedirectResponse
    {
        abort_if($seminar->isDraft() && ! Auth::user()?->canCheckIn(), 404);

        // Đảm bảo câu hỏi thuộc đúng seminar trên URL
        abort_unless($question->seminar_id === $seminar->id, 404);

        $upvoted = DB::transaction(function () use ($question): bool {
            $now = now();
            $inserted = DB::table('seminar_question_upvotes')->insertOrIgnore([
                'seminar_question_id' => $question->id,
                'user_id' => Auth::id(),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($inserted === 0) {
                return false;
            }

            // Tăng số lượt bình chọn trong CSDL lên 1 khi chèn mới thành công
            $question->increment('upvotes');

            return true;
        });

        if (! $upvoted) {
            return back()->with('err', 'Bạn đã bình chọn cho câu hỏi này rồi.');
        }

        return back()->with('ok', 'Đã bình chọn cho câu hỏi.');
    }

    /**
     * Trả lời câu hỏi Q&A (chỉ dành cho Admin hoặc CTV điểm danh).
     */
    public function answerQuestion(Request $request, Seminar $seminar, SeminarQuestion $question): RedirectResponse
    {
        abort_unless(Auth::user()?->canCheckIn() && $question->seminar_id === $seminar->id, 403);

        $validated = $request->validate([
            'answer' => 'required|string|max:2000',
        ]);

        // Lưu câu trả lời và thời điểm phản hồi
        $question->update([
            'answer' => $validated['answer'],
            'answered_at' => now(),
        ]);

        return back()->with('ok', 'Đã phản hồi câu hỏi.');
    }

    /**
     * Xóa một câu hỏi Q&A (cho phép Admin/CTV hoặc chính người đã đặt câu hỏi).
     */
    public function destroyQuestion(Seminar $seminar, SeminarQuestion $question): RedirectResponse
    {
        abort_unless($question->seminar_id === $seminar->id, 404);
        abort_unless(Auth::user()?->canCheckIn() || $question->user_id === Auth::id(), 403);

        $question->delete();

        return back()->with('ok', 'Đã xóa câu hỏi.');
    }
}
