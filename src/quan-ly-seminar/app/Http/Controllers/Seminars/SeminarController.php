<?php

namespace App\Http\Controllers\Seminars;

use App\Http\Controllers\Controller;
use App\Mail\SeminarRegisteredMail;
use App\Mail\WaitlistPromotedMail;
use App\Models\Category;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Controller chính phục vụ người dùng & sinh viên:
 * - Hiển thị trang chào mừng (khách) hoặc bảng tin seminar kèm bộ lọc & Hero Spotlight (đã đăng nhập)
 * - Xem chi tiết seminar, phát hiện trùng lịch học/hội thảo, gợi ý seminar liên quan
 * - Quản lý "Seminar của tôi", đăng ký / vào hàng chờ, hủy đăng ký & tải file lịch .ics
 */
class SeminarController extends Controller
{
    /**
     * Hiển thị trang chủ: khách xem trang chào mừng (trừ khi có bộ lọc tìm kiếm), thành viên vào thẳng lịch hội thảo.
     */
    public function index(Request $request): View
    {
        $heroStats = $this->getHeroStats();

        // Khách chưa đăng nhập vào trang gốc không kèm bộ lọc -> hiển thị trang chào mừng riêng biệt
        if (! Auth::check() && ! $request->hasAny(['q', 'category', 'status', 'sort', 'page'])) {
            return view('seminars.welcome', [
                'heroStats' => $heroStats,
            ]);
        }

        return $this->renderCatalog($request, $heroStats);
    }

    /**
     * Hiển thị trang lịch hội thảo công khai kèm bộ lọc & sự kiện nổi bật cho cả khách vãng lai và thành viên.
     */
    public function browse(Request $request): View
    {
        return $this->renderCatalog($request, $this->getHeroStats());
    }

    /**
     * Lấy thống kê tổng quan hiển thị trên thanh số liệu Hero (cache ngắn hạn 60s, tự xóa khi dữ liệu thay đổi).
     *
     * @return array{upcoming: int, registrations: int, speakers: int}
     */
    private function getHeroStats(): array
    {
        return Cache::remember('seminarhub.hero_stats', 60, fn (): array => [
            'upcoming' => Seminar::where('status', 'open')->where('ends_at', '>=', now())->count(),
            'registrations' => Registration::whereNotIn('status', ['waitlist', 'pending'])->count(),
            'speakers' => Seminar::where('status', '!=', 'draft')->distinct('speaker')->count('speaker'),
        ]);
    }

    /**
     * Truy vấn và dựng giao diện danh sách seminar công khai kèm bộ lọc, sự kiện tiêu điểm và thống kê cá nhân.
     *
     * @param  array{upcoming: int, registrations: int, speakers: int}  $heroStats
     */
    private function renderCatalog(Request $request, array $heroStats): View
    {

        // Khởi tạo truy vấn danh sách seminar công khai (loại bỏ bản nháp draft)
        $query = Seminar::with('category')
            ->withCount(['registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending'])])
            ->where('status', '!=', 'draft');

        $status = $request->input('status');

        // Lọc theo trạng thái thời gian / đăng ký
        if ($status === 'ended') {
            $query->where('ends_at', '<', now());
        } elseif ($status === 'open') {
            // Đang mở: trạng thái open, còn hạn đăng ký, chưa kết thúc và số chỗ đã đặt < sức chứa
            $query->where('status', 'open')
                ->where('register_until', '>', now())
                ->where('ends_at', '>=', now())
                ->whereRaw('(SELECT COUNT(*) FROM registrations WHERE registrations.seminar_id = seminars.id AND registrations.status NOT IN (?, ?)) < seminars.capacity', ['waitlist', 'pending']);
        } elseif ($status === 'upcoming') {
            $query->where('status', 'open')
                ->where('starts_at', '>', now());
        } else {
            // Mặc định hiển thị các buổi đang hoặc sắp diễn ra
            $query->where('ends_at', '>=', now());
        }

        // Tìm kiếm theo tên buổi, tên diễn giả hoặc địa điểm tổ chức
        if ($kw = $request->filled('q') ? trim((string) $request->input('q')) : null) {
            $query->where(function ($sub) use ($kw) {
                $sub->where('title', 'like', "%{$kw}%")
                    ->orWhere('speaker', 'like', "%{$kw}%")
                    ->orWhere('location', 'like', "%{$kw}%");
            });
        }

        // Lọc theo chủ đề chuyên môn
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Sắp xếp danh sách theo lựa chọn của người dùng
        $sort = $request->input('sort', 'starts_at');
        if ($sort === 'popular') {
            $query->orderByDesc('registrations_count')->orderBy('starts_at');
        } elseif ($sort === 'newest') {
            $query->orderByDesc('created_at');
        } elseif ($status === 'ended') {
            $query->orderByDesc('starts_at');
        } else {
            $query->orderBy('starts_at');
        }

        // Chỉ hiển thị thẻ Spotlight sự kiện nổi bật khi không áp dụng bộ lọc tìm kiếm
        $showHeroSpotlight = ! $request->hasAny(['q', 'category', 'status']);
        $nextSeminar = null;
        $featuredMeta = null;

        if ($showHeroSpotlight) {
            $featuredQuery = fn () => Seminar::with('category')
                ->withCount(['registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending'])])
                ->where('status', 'open');

            // Ưu tiên 1: Buổi sắp khai mạc gần nhất (chưa đến starts_at)
            $nextSeminar = $featuredQuery()
                ->where('starts_at', '>', now())
                ->orderBy('starts_at')
                ->first();

            if ($nextSeminar) {
                $featuredMeta = [
                    'mode' => 'upcoming',
                    'badge' => 'Sắp diễn ra tiếp theo',
                    'countdown_label' => 'Đếm ngược giờ khai mạc',
                    'target' => $nextSeminar->starts_at,
                    'ended_label' => 'LIVE',
                ];
            } else {
                // Ưu tiên 2: Buổi đang diễn ra nhưng vẫn còn hạn mở đăng ký
                $nextSeminar = $featuredQuery()
                    ->where('ends_at', '>=', now())
                    ->where('register_until', '>', now())
                    ->orderBy('register_until')
                    ->orderBy('starts_at')
                    ->first();

                if ($nextSeminar) {
                    $featuredMeta = [
                        'mode' => 'registering',
                        'badge' => 'Đang mở đăng ký',
                        'countdown_label' => 'Thời gian còn lại để đăng ký',
                        'target' => $nextSeminar->register_until,
                        'ended_label' => 'ĐÓNG',
                    ];
                } else {
                    // Ưu tiên 3: Buổi đang diễn ra trong thời gian tổ chức
                    $nextSeminar = $featuredQuery()
                        ->where('ends_at', '>=', now())
                        ->orderBy('ends_at')
                        ->first();

                    if ($nextSeminar) {
                        $featuredMeta = [
                            'mode' => 'ongoing',
                            'badge' => 'Đang diễn ra',
                            'countdown_label' => 'Thời gian sự kiện còn lại',
                            'target' => $nextSeminar->ends_at,
                            'ended_label' => 'HẾT',
                        ];
                    }
                }
            }
        }

        // Lấy danh sách vé hiện có của người dùng đã đăng nhập để gắn badge trạng thái trực tiếp lên từng card
        if (Auth::check()) {
            $userRegistrations = Registration::where('user_id', Auth::id())
                ->with('seminar:id,ends_at,training_points')
                ->get();

            $myRegistrations = $userRegistrations->keyBy('seminar_id');
            // Thống kê nhanh cho thanh chào mừng đầu trang (số vé sắp tới & tổng ĐRL đã tích lũy)
            $myQuickStats = [
                'upcoming' => $userRegistrations->filter(fn (Registration $reg): bool => $reg->seminar !== null && $reg->seminar->ends_at->gte(now()))->count(),
                'training_points' => (int) $userRegistrations->filter(fn (Registration $reg): bool => $reg->isCheckedIn())->sum(fn (Registration $reg): int => (int) ($reg->seminar->training_points ?? 0)),
            ];
        } else {
            $myRegistrations = collect();
            $myQuickStats = [
                'upcoming' => 0,
                'training_points' => 0,
            ];
        }

        return view('seminars.index', [
            'seminars' => $query->paginate(9)->withQueryString(),
            'categories' => Category::withCount(['seminars' => fn ($q) => $q->where('status', '!=', 'draft')->where('ends_at', '>=', now())])
                ->orderBy('name')
                ->get(),
            'heroStats' => $heroStats,
            'nextSeminar' => $nextSeminar,
            'featuredMeta' => $featuredMeta,
            'showHeroSpotlight' => $showHeroSpotlight,
            'myRegistrations' => $myRegistrations,
            'myQuickStats' => $myQuickStats,
        ]);
    }

    /**
     * Hiển thị chi tiết một buổi seminar: nội dung, lịch trình, trạng thái vé, cảnh báo trùng lịch, đánh giá & Q&A.
     */
    public function show(Seminar $seminar): View
    {
        // Chặn người dùng thường xem seminar đang ở trạng thái Bản nháp
        if ($seminar->isDraft() && ! Auth::user()?->canCheckIn()) {
            abort(404);
        }

        // Nạp đầy đủ bộ đếm đăng ký, hàng chờ, đánh giá, hỏi đáp cùng dữ liệu người dùng liên quan
        $seminar->loadCount([
            'registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending']),
            'registrations as waitlist_count' => fn ($q) => $q->where('status', 'waitlist'),
            'feedbacks',
            'questions',
        ])->load([
            'category',
            'feedbacks.user',
            'questions' => fn ($q) => $q->with('user')->orderByDesc('upvotes')->latest(),
        ]);

        // Kiểm tra người dùng hiện tại đã đăng ký buổi này chưa
        $registration = Auth::check()
            ? $seminar->registrations()->where('user_id', Auth::id())->first()
            : null;
        $joined = $registration !== null;

        // Lấy bài đánh giá trước đó của chính người dùng (nếu có) để cho phép sửa lại
        $myFeedback = Auth::check()
            ? $seminar->feedbacks->firstWhere('user_id', Auth::id())
            : null;

        // Kiểm tra xem buổi seminar này có bị trùng khung giờ với buổi khác mà sinh viên đã đăng ký không
        $conflictingSeminar = null;
        if (Auth::check() && ! $joined && $seminar->isUpcoming()) {
            $conflictingSeminar = Seminar::where('id', '!=', $seminar->id)
                ->where('status', 'open')
                ->where('starts_at', '<', $seminar->ends_at)
                ->where('ends_at', '>', $seminar->starts_at)
                ->whereHas('registrations', fn ($q) => $q->where('user_id', Auth::id()))
                ->orderBy('starts_at')
                ->first();
        }

        // Lấy tối đa 3 buổi seminar liên quan khác (ưu tiên cùng chủ đề lên trước)
        $relatedSeminars = Seminar::with('category')
            ->withCount(['registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending'])])
            ->where('id', '!=', $seminar->id)
            ->where('status', 'open')
            ->where('ends_at', '>=', now())
            ->when($seminar->category_id, fn ($q) => $q->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$seminar->category_id]))
            ->orderBy('starts_at')
            ->limit(3)
            ->get();

        // Nạp danh sách ID câu hỏi mà người dùng hiện tại đã bình chọn (1 truy vấn duy nhất từ DB)
        $upvotedQuestionIds = Auth::check() && $seminar->questions->isNotEmpty()
            ? DB::table('seminar_question_upvotes')
                ->where('user_id', Auth::id())
                ->whereIn('seminar_question_id', $seminar->questions->pluck('id'))
                ->pluck('seminar_question_id')
                ->flip()
            : collect();

        return view('seminars.show', compact('seminar', 'joined', 'registration', 'relatedSeminars', 'myFeedback', 'conflictingSeminar', 'upvotedQuestionIds'));
    }

    /**
     * Hiển thị trang "Seminar của tôi": danh sách vé QR sắp tới / đã qua và tổng Điểm rèn luyện tích lũy.
     */
    public function mySeminars(Request $request): View
    {
        $user = Auth::user();
        $tab = $request->input('tab', 'upcoming');

        // Nạp toàn bộ lượt đăng ký của tài khoản kèm thông tin seminar và chủ đề
        $allRegistrations = Registration::with(['seminar' => fn ($q) => $q->with('category')->withCount(['registrations' => fn ($sq) => $sq->whereNotIn('status', ['waitlist', 'pending'])])])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // Chia tách nhóm Sắp/đang diễn ra và Đã kết thúc
        $upcoming = $allRegistrations->filter(fn ($reg) => $reg->seminar && $reg->seminar->ends_at->gte(now()))
            ->sortBy(fn ($reg) => $reg->seminar->starts_at);
        $past = $allRegistrations->filter(fn ($reg) => $reg->seminar && $reg->seminar->ends_at->lt(now()))
            ->sortByDesc(fn ($reg) => $reg->seminar->starts_at);

        // Tính tổng số buổi đã điểm danh và tổng ĐRL đạt được
        $attendedRegs = $allRegistrations->filter(fn ($reg) => $reg->isCheckedIn());
        $totalPoints = $attendedRegs->sum(fn ($reg) => $reg->seminar->training_points ?? 0);

        $stats = [
            'total' => $allRegistrations->count(),
            'upcoming' => $upcoming->count(),
            'attended' => $attendedRegs->count(),
            'training_points' => $totalPoints,
        ];

        $registrations = $tab === 'past' ? $past : $upcoming;

        return view('seminars.my-seminars', compact('registrations', 'stats', 'tab'));
    }

    /**
     * Đăng ký tham dự seminar (kiểm tra khóa/lớp đối tượng, phê duyệt thủ công hoặc tự động vào hàng chờ).
     */
    public function register(Seminar $seminar): RedirectResponse
    {
        $user = Auth::user();

        // Chạy trong DB transaction + khóa hàng (`lockForUpdate`) để tránh race condition vượt sức chứa
        $result = DB::transaction(function () use ($seminar, $user) {
            $s = Seminar::lockForUpdate()->findOrFail($seminar->id);

            // Kiểm tra trạng thái mở và thời hạn đăng ký
            if ($s->status !== 'open' || now()->gte($s->register_until)) {
                return 'Seminar này đã đóng đăng ký.';
            }

            // Tránh đăng ký trùng lặp 2 lần cùng 1 buổi
            if ($s->registrations()->where('user_id', $user->id)->exists()) {
                return 'Bạn đã đăng ký seminar này rồi.';
            }

            // Kiểm tra điều kiện đối tượng khóa/lớp (target_cohort) theo MSSV
            if (! $s->matchesTargetCohort($user->student_code)) {
                return "Buổi seminar này giới hạn đối tượng tham dự theo mã khóa/lớp ({$s->target_cohort}). Vui lòng cập nhật đúng MSSV trong Hồ sơ cá nhân.";
            }

            // Xác định trạng thái vé: chờ duyệt (pending) | danh sách chờ (waitlist) | chính thức (registered)
            if ($s->requires_approval) {
                $status = 'pending';
            } else {
                $activeCount = $s->activeRegistrations()->count();
                $status = $activeCount >= $s->capacity ? 'waitlist' : 'registered';
            }

            return $s->registrations()->create([
                'user_id' => $user->id,
                'status' => $status,
            ]);
        });

        // Nếu transaction trả về chuỗi thông báo lỗi -> quay lại kèm flash err
        if (is_string($result)) {
            return back()->with('err', $result);
        }

        // Nạp quan hệ để gửi email xác nhận đăng ký / thông báo trạng thái vé
        $result->load(['user', 'seminar']);
        if ($result->user?->email) {
            Mail::to($result->user->email)->send(new SeminarRegisteredMail($result));
        }

        if ($result->isPendingApproval()) {
            return back()->with('ok', 'Đã gửi yêu cầu đăng ký! Vui lòng chờ Ban tổ chức phê duyệt.');
        }

        if ($result->isWaitlisted()) {
            return back()->with('ok', 'Seminar đã đủ chỗ chính thức. Bạn đã được thêm vào danh sách chờ và sẽ tự động nhận vé khi có người hủy!');
        }

        return back()->with('ok', 'Đăng ký thành công! Bạn có thể xem vé QR tại mục "Seminar của tôi".');
    }

    /**
     * Hủy đăng ký trước giờ seminar bắt đầu và tự động đôn sinh viên đầu hàng chờ lên chính thức.
     */
    public function cancel(Seminar $seminar): RedirectResponse
    {
        // Không cho phép hủy khi buổi seminar đã tới giờ diễn ra
        if (now()->gte($seminar->starts_at)) {
            return back()->with('err', 'Seminar đã bắt đầu, không thể hủy đăng ký.');
        }

        $promoted = null;

        $error = DB::transaction(function () use ($seminar, &$promoted) {
            $s = Seminar::lockForUpdate()->findOrFail($seminar->id);
            $registration = $s->registrations()->where('user_id', Auth::id())->first();

            if (! $registration) {
                return 'Bạn chưa đăng ký seminar này.';
            }

            // Đã điểm danh thì không thể tự hủy đăng ký
            if ($registration->isCheckedIn()) {
                return 'Bạn đã điểm danh tham dự, không thể hủy đăng ký.';
            }

            // Ghi nhận xem vé vừa hủy có phải vé chính thức chiếm chỗ hay không
            $wasOfficial = ! $registration->isWaitlisted() && ! $registration->isPendingApproval();
            $registration->delete();

            // Nếu giải phóng 1 chỗ trống -> đôn người đăng ký sớm nhất trong danh sách chờ lên chính thức
            if ($wasOfficial && $s->activeRegistrations()->count() < $s->capacity) {
                $nextWaitlisted = $s->waitlistedRegistrations()->oldest()->first();
                if ($nextWaitlisted) {
                    $nextWaitlisted->update(['status' => 'registered']);
                    $promoted = $nextWaitlisted;
                }
            }

            return null;
        });

        if ($error !== null) {
            return back()->with('err', $error);
        }

        // Gửi email chúc mừng cho người vừa được đôn từ danh sách chờ lên vé chính thức
        if ($promoted) {
            $promoted->load(['user', 'seminar']);
            if ($promoted->user?->email) {
                Mail::to($promoted->user->email)->send(new WaitlistPromotedMail($promoted));
            }
        }

        return back()->with('ok', 'Đã hủy đăng ký.');
    }

    /**
     * Xuất tệp lịch iCalendar (.ics) để sinh viên thêm trực tiếp vào Google Calendar / Apple Calendar.
     */
    public function calendar(Seminar $seminar): Response
    {
        // Chặn tải lịch của bản nháp nếu không phải Ban tổ chức/CTV
        if ($seminar->isDraft() && ! Auth::user()?->canCheckIn()) {
            abort(404);
        }

        // Chuyển đổi mốc thời gian về chuẩn UTC theo đặc tả RFC 5545 của tệp .ics
        $dtStart = $seminar->starts_at->copy()->utc()->format('Ymd\THis\Z');
        $dtEnd = $seminar->ends_at->copy()->utc()->format('Ymd\THis\Z');
        $dtStamp = now()->utc()->format('Ymd\THis\Z');
        $uid = "seminar-{$seminar->id}@seminarhub.local";
        $summary = str_replace(["\r", "\n"], ' ', $seminar->title);
        $location = str_replace(["\r", "\n"], ' ', $seminar->location);
        $description = str_replace(["\r\n", "\n"], '\\n', $seminar->description);

        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//SeminarHub Khoa CNTT//VI',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            "UID:{$uid}",
            "DTSTAMP:{$dtStamp}",
            "DTSTART:{$dtStart}",
            "DTEND:{$dtEnd}",
            "SUMMARY:{$summary}",
            "LOCATION:{$location}",
            "DESCRIPTION:{$description}",
            'END:VEVENT',
            'END:VCALENDAR',
        ]);

        $fileName = 'lich-seminar-'.Str::slug($seminar->title).'.ics';

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }
}
