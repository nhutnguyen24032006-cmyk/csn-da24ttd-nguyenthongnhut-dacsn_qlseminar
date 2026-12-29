<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;
use App\Support\CsvHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller báo cáo & giám sát hệ thống cho Ban tổ chức:
 * - Dashboard thống kê trực quan (theo tháng, chủ đề, top seminar, top sinh viên)
 * - Xuất báo cáo tổng hợp seminar & sinh viên ra file CSV (hỗ trợ lọc khoảng ngày)
 * - Tra cứu nhật ký hoạt động quản trị (ActivityLog)
 */
class DashboardController extends Controller
{
    /**
     * Phân tích cặp tham số lọc ngày `from` và `to` trên query string.
     *
     * @return array{from: ?Carbon, to: ?Carbon, fromInput: string, toInput: string}
     */
    private function parseDashboardDateRange(Request $request): array
    {
        $from = null;
        $to = null;
        $fromRaw = trim((string) $request->input('from', ''));
        $toRaw = trim((string) $request->input('to', ''));

        // Chỉ parse khi đúng định dạng YYYY-MM-DD
        if ($fromRaw !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromRaw)) {
            $from = Carbon::createFromFormat('Y-m-d', $fromRaw)?->startOfDay();
        }

        if ($toRaw !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $toRaw)) {
            $to = Carbon::createFromFormat('Y-m-d', $toRaw)?->endOfDay();
        }

        // Nếu người dùng nhập ngày bắt đầu > ngày kết thúc thì tự động hoán đổi lại
        if ($from && $to && $from->gt($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        return [
            'from' => $from,
            'to' => $to,
            'fromInput' => $from ? $from->format('Y-m-d') : '',
            'toInput' => $to ? $to->format('Y-m-d') : '',
        ];
    }

    /**
     * Gom nhóm và tính tỷ lệ chuyên cần + tổng Điểm rèn luyện theo từng sinh viên.
     *
     * @param  Collection<int, int>  $seminarIds
     * @return Collection<int, array{user: User, registered_count: int, attended_count: int, attendance_rate: float, training_points: int, attended_titles: string}>
     */
    private function buildStudentSummary(Collection $seminarIds): Collection
    {
        if ($seminarIds->isEmpty()) {
            return collect();
        }

        // Eager load thông tin user và các cột cần thiết của seminar để tránh query N+1
        $registrations = Registration::with(['user', 'seminar:id,title,training_points,starts_at'])
            ->whereIn('seminar_id', $seminarIds)
            ->get();

        return $registrations
            ->filter(fn (Registration $reg): bool => $reg->user !== null)
            ->groupBy('user_id')
            ->map(function (Collection $userRegs): array {
                /** @var Registration $first */
                $first = $userRegs->first();
                // Chỉ tính lượt đăng ký chính thức (loại trừ hàng chờ & chờ duyệt)
                $officialRegs = $userRegs->filter(
                    fn (Registration $reg): bool => ! $reg->isWaitlisted() && ! $reg->isPendingApproval()
                );
                // Lượt đã có dấu check-in hợp lệ
                $attendedRegs = $userRegs->filter(fn (Registration $reg): bool => $reg->isCheckedIn());
                $registeredCount = $officialRegs->count();
                $attendedCount = $attendedRegs->count();
                $attendanceRate = $registeredCount > 0 ? round(($attendedCount / $registeredCount) * 100, 1) : 0.0;
                $trainingPoints = (int) $attendedRegs->sum(fn (Registration $reg): int => (int) ($reg->seminar->training_points ?? 0));
                $attendedTitles = $attendedRegs
                    ->map(fn (Registration $reg): string => (string) ($reg->seminar->title ?? ''))
                    ->filter()
                    ->unique()
                    ->implode('; ');

                return [
                    'user' => $first->user,
                    'registered_count' => $registeredCount,
                    'attended_count' => $attendedCount,
                    'attendance_rate' => $attendanceRate,
                    'training_points' => $trainingPoints,
                    'attended_titles' => $attendedTitles,
                ];
            })
            ->sort(function (array $a, array $b): int {
                // Ưu tiên xếp hạng theo tổng ĐRL giảm dần -> số buổi tham dự -> số buổi đăng ký
                if ($a['training_points'] !== $b['training_points']) {
                    return $b['training_points'] <=> $a['training_points'];
                }
                if ($a['attended_count'] !== $b['attended_count']) {
                    return $b['attended_count'] <=> $a['attended_count'];
                }

                return $b['registered_count'] <=> $a['registered_count'];
            })
            ->values();
    }

    /**
     * Tạo hậu tố tên file CSV tương ứng với khoảng ngày lọc báo cáo.
     */
    private function exportRangeSuffix(string $fromInput, string $toInput): string
    {
        if ($fromInput !== '' && $toInput !== '') {
            return "-tu-{$fromInput}-den-{$toInput}";
        }
        if ($fromInput !== '') {
            return "-tu-{$fromInput}";
        }
        if ($toInput !== '') {
            return "-den-{$toInput}";
        }

        return '';
    }

    /**
     * Hiển thị Dashboard thống kê tổng quan, biểu đồ theo tháng/chủ đề và bảng xếp hạng sinh viên.
     */
    public function dashboard(Request $request): View
    {
        $range = $this->parseDashboardDateRange($request);
        $from = $range['from'];
        $to = $range['to'];
        $fromInput = $range['fromInput'];
        $toInput = $range['toInput'];

        // Nạp danh sách seminar kèm các bộ đếm tổng hợp (đăng ký, check-in, hàng chờ, đánh giá TB)
        $seminarsQuery = Seminar::with('category')
            ->withCount([
                'registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending']),
                'registrations as checked_in_count' => fn ($q) => $q->whereNotNull('checked_in_at'),
                'registrations as waitlist_count' => fn ($q) => $q->where('status', 'waitlist'),
                'feedbacks',
            ])
            ->withAvg('feedbacks', 'rating');

        if ($from) {
            $seminarsQuery->where('starts_at', '>=', $from);
        }
        if ($to) {
            $seminarsQuery->where('starts_at', '<=', $to);
        }

        $seminars = $seminarsQuery->orderBy('starts_at')->get();
        $filteredSeminarIds = $seminars->pluck('id');

        // Tính các chỉ số KPI tổng quan
        $totalSeminars = $seminars->count();
        $totalRegistrations = (int) $seminars->sum('registrations_count');
        $totalCheckedIn = (int) $seminars->sum('checked_in_count');
        $totalWaitlist = (int) $seminars->sum('waitlist_count');
        $attendanceRate = $totalRegistrations > 0 ? round(($totalCheckedIn / $totalRegistrations) * 100, 1) : 0;

        // Gộp điểm đánh giá sao trung bình và tổng lượt đánh giá thành 1 câu truy vấn duy nhất
        if ($filteredSeminarIds->isEmpty()) {
            $avgRating = 0.0;
            $feedbackCount = 0;
        } else {
            $feedbackSummary = Feedback::whereIn('seminar_id', $filteredSeminarIds)
                ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total')
                ->first();
            $avgRating = round((float) ($feedbackSummary->avg_rating ?? 0), 1);
            $feedbackCount = (int) ($feedbackSummary->total ?? 0);
        }

        // Tổng ĐRL đã cấp = tổng (số người check-in * ĐRL của từng buổi)
        $totalTrainingPoints = (int) $seminars->sum(
            fn (Seminar $seminar): int => (int) $seminar->checked_in_count * (int) ($seminar->training_points ?? 0)
        );

        // Thống kê phân bổ theo từng chủ đề chuyên môn
        $byCategory = Category::orderBy('name')->get()->map(function (Category $cat) use ($seminars): array {
            $catSeminars = $seminars->where('category_id', $cat->id);

            return [
                'name' => $cat->name,
                'seminars_count' => $catSeminars->count(),
                'registrations_count' => (int) $catSeminars->sum('registrations_count'),
                'checked_in_count' => (int) $catSeminars->sum('checked_in_count'),
            ];
        });

        $uncategorized = $seminars->whereNull('category_id');
        if ($uncategorized->isNotEmpty()) {
            $byCategory->push([
                'name' => 'Chưa phân loại',
                'seminars_count' => $uncategorized->count(),
                'registrations_count' => (int) $uncategorized->sum('registrations_count'),
                'checked_in_count' => (int) $uncategorized->sum('checked_in_count'),
            ]);
        }

        // Thống kê xu hướng theo từng tháng (YYYY-MM)
        $byMonth = $seminars
            ->filter(fn (Seminar $seminar): bool => $seminar->starts_at !== null)
            ->groupBy(fn (Seminar $seminar): string => $seminar->starts_at->format('Y-m'))
            ->sortKeys()
            ->map(function (Collection $monthSeminars, string $monthKey): array {
                $regCount = (int) $monthSeminars->sum('registrations_count');
                $checkCount = (int) $monthSeminars->sum('checked_in_count');
                $monthDate = Carbon::createFromFormat('Y-m', $monthKey);

                return [
                    'key' => $monthKey,
                    'label' => $monthDate ? 'Thg '.$monthDate->format('m/Y') : $monthKey,
                    'seminars_count' => $monthSeminars->count(),
                    'registrations_count' => $regCount,
                    'checked_in_count' => $checkCount,
                    'attendance_rate' => $regCount > 0 ? round(($checkCount / $regCount) * 100, 1) : 0.0,
                ];
            })
            ->values();

        // Top 6 seminar thu hút đông nhất & top 10 sinh viên tích cực nhất
        $topSeminars = $seminars->sortByDesc('registrations_count')->take(6)->values();
        $studentSummary = $this->buildStudentSummary($filteredSeminarIds);
        $topStudents = $studentSummary->take(10);
        $totalActiveStudents = $studentSummary->count();

        return view('admin.dashboard', compact(
            'totalSeminars',
            'totalRegistrations',
            'totalCheckedIn',
            'totalWaitlist',
            'attendanceRate',
            'avgRating',
            'feedbackCount',
            'totalTrainingPoints',
            'byCategory',
            'byMonth',
            'topSeminars',
            'topStudents',
            'totalActiveStudents',
            'fromInput',
            'toInput'
        ));
    }

    /**
     * Xuất báo cáo tổng hợp các buổi seminar ra file CSV (chuẩn UTF-8 BOM cho Excel).
     */
    public function exportSeminarsSummary(Request $request): StreamedResponse
    {
        $range = $this->parseDashboardDateRange($request);
        $from = $range['from'];
        $to = $range['to'];
        $fromInput = $range['fromInput'];
        $toInput = $range['toInput'];

        $query = Seminar::with('category')
            ->withCount([
                'registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending']),
                'registrations as checked_in_count' => fn ($q) => $q->whereNotNull('checked_in_at'),
                'registrations as waitlist_count' => fn ($q) => $q->where('status', 'waitlist'),
                'feedbacks',
            ])
            ->withAvg('feedbacks', 'rating');

        if ($from) {
            $query->where('starts_at', '>=', $from);
        }
        if ($to) {
            $query->where('starts_at', '<=', $to);
        }

        $seminars = $query->orderByDesc('starts_at')->get();
        $suffix = $this->exportRangeSuffix($fromInput, $toInput);
        $fileName = "bao-cao-tong-hop-seminar{$suffix}.csv";

        ActivityLog::record('report.export_seminars', "Xuất báo cáo tổng hợp {$seminars->count()} buổi seminar");

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($seminars) {
            $handle = fopen('php://output', 'w');
            // Ghi UTF-8 BOM để Excel hiển thị đúng tiếng Việt có dấu
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'STT',
                'Tên buổi seminar',
                'Chủ đề',
                'Diễn giả',
                'Thời gian bắt đầu',
                'Địa điểm',
                'Trạng thái',
                'Sức chứa',
                'Đăng ký chính thức',
                'Danh sách chờ',
                'Đã điểm danh',
                'Tỷ lệ điểm danh (%)',
                'Điểm rèn luyện',
                'Đánh giá TB',
                'Số lượt đánh giá',
            ]);

            $statusMap = [
                'open' => 'Công bố',
                'draft' => 'Bản nháp',
                'cancelled' => 'Đã hủy',
            ];

            foreach ($seminars as $index => $seminar) {
                $regCount = (int) $seminar->registrations_count;
                $checkCount = (int) $seminar->checked_in_count;
                $rate = $regCount > 0 ? round(($checkCount / $regCount) * 100, 1) : 0;
                $avg = $seminar->feedbacks_avg_rating !== null ? round((float) $seminar->feedbacks_avg_rating, 1) : '';

                fputcsv($handle, CsvHelper::sanitizeRow([
                    $index + 1,
                    $seminar->title,
                    $seminar->category->name ?? 'Chưa phân loại',
                    $seminar->speaker,
                    $seminar->starts_at ? $seminar->starts_at->format('d/m/Y H:i') : '',
                    $seminar->location,
                    $statusMap[$seminar->status] ?? $seminar->status,
                    $seminar->capacity,
                    $regCount,
                    (int) $seminar->waitlist_count,
                    $checkCount,
                    $rate,
                    (int) ($seminar->training_points ?? 0),
                    $avg,
                    (int) $seminar->feedbacks_count,
                ]));
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Xuất bảng tổng hợp sinh viên tham dự & Điểm rèn luyện ra file CSV (chuẩn UTF-8 BOM).
     */
    public function exportStudentsSummary(Request $request): StreamedResponse
    {
        $range = $this->parseDashboardDateRange($request);
        $from = $range['from'];
        $to = $range['to'];
        $fromInput = $range['fromInput'];
        $toInput = $range['toInput'];

        $seminarQuery = Seminar::query();
        if ($from) {
            $seminarQuery->where('starts_at', '>=', $from);
        }
        if ($to) {
            $seminarQuery->where('starts_at', '<=', $to);
        }

        $seminarIds = $seminarQuery->pluck('id');
        $students = $this->buildStudentSummary($seminarIds);
        $suffix = $this->exportRangeSuffix($fromInput, $toInput);
        $fileName = "tong-hop-sinh-vien-tham-du{$suffix}.csv";

        ActivityLog::record('report.export_students', "Xuất bảng tổng hợp điểm danh & điểm rèn luyện của {$students->count()} sinh viên");

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($students) {
            $handle = fopen('php://output', 'w');
            // Ghi UTF-8 BOM để Excel hiển thị đúng tiếng Việt
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'STT',
                'Họ và tên',
                'Mã số SV / CB',
                'Email',
                'Số điện thoại',
                'Số buổi đăng ký',
                'Số buổi đã điểm danh',
                'Tỷ lệ tham dự (%)',
                'Tổng điểm rèn luyện',
                'Danh sách seminar đã tham dự',
            ]);

            foreach ($students as $index => $row) {
                $user = $row['user'];
                fputcsv($handle, CsvHelper::sanitizeRow([
                    $index + 1,
                    $user->name ?? '',
                    $user->student_code ?? '',
                    $user->email ?? '',
                    CsvHelper::sanitizePhone($user->phone ?? null),
                    $row['registered_count'],
                    $row['attended_count'],
                    $row['attendance_rate'],
                    $row['training_points'],
                    $row['attended_titles'],
                ]));
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Hiển thị danh sách nhật ký thao tác hệ thống (hỗ trợ tìm theo hành động hoặc mô tả).
     */
    public function logs(Request $request): View
    {
        // Nạp nhật ký mới nhất kèm người thực hiện
        $query = ActivityLog::with('user')->latest();

        // Lọc theo từ khóa tìm kiếm trên mô tả hoặc mã hành động
        if ($search = $request->filled('q') ? trim((string) $request->input('q')) : null) {
            $query->where(function ($sub) use ($search) {
                $sub->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%");
            });
        }

        // Phân trang 20 dòng mỗi trang và giữ lại tham số tìm kiếm
        $logs = $query->paginate(20)->withQueryString();

        return view('admin.logs.index', compact('logs'));
    }
}
