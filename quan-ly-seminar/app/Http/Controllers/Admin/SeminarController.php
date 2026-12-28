<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveSeminarRequest;
use App\Mail\WaitlistPromotedMail;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller quản trị Seminar dành cho Ban tổ chức & CTV:
 * - Danh sách quản trị kèm bộ lọc & thống kê tổng quát
 * - Tạo mới, chỉnh sửa, nhân bản (bản sao độc lập file), bật/tắt trạng thái và xóa seminar
 * - Xem trang điều phối điểm danh, xuất CSV danh sách tham dự và in phiếu điểm danh giấy
 */
class SeminarController extends Controller
{
    /**
     * Hiển thị danh sách quản trị các buổi seminar kèm bộ lọc và số liệu thống kê nhanh.
     */
    public function index(Request $request): View
    {
        // Gộp truy vấn đếm các chỉ số KPI trên bảng seminars và registrations
        $seminarKpi = Seminar::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_count,
            SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft_count,
            SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count
        ")->first();

        $registrationKpi = Registration::selectRaw("
            SUM(CASE WHEN status NOT IN ('waitlist', 'pending') THEN 1 ELSE 0 END) as official_count,
            SUM(CASE WHEN checked_in_at IS NOT NULL THEN 1 ELSE 0 END) as checked_in_count
        ")->first();

        $stats = [
            'total' => (int) ($seminarKpi->total ?? 0),
            'open' => (int) ($seminarKpi->open_count ?? 0),
            'draft' => (int) ($seminarKpi->draft_count ?? 0),
            'registrations' => (int) ($registrationKpi->official_count ?? 0),
            'checked_in' => (int) ($registrationKpi->checked_in_count ?? 0),
            'cancelled' => (int) ($seminarKpi->cancelled_count ?? 0),
        ];

        // Truy vấn seminar kèm chủ đề và bộ đếm lượt chính thức / hàng chờ / đã check-in
        $query = Seminar::with('category')->withCount([
            'registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending']),
            'registrations as waitlist_count' => fn ($q) => $q->where('status', 'waitlist'),
            'registrations as checked_in_count' => fn ($q) => $q->whereNotNull('checked_in_at'),
        ]);

        // Tìm kiếm theo tên seminar, diễn giả hoặc địa điểm
        if ($search = $request->filled('q') ? trim((string) $request->input('q')) : null) {
            $query->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('speaker', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Lọc theo chủ đề chuyên môn
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // Lọc theo trạng thái (đang mở, nháp, hủy, sắp tới, đã qua, đã đầy)
        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'open') {
                $query->where('status', 'open');
            } elseif ($status === 'draft') {
                $query->where('status', 'draft');
            } elseif ($status === 'cancelled') {
                $query->where('status', 'cancelled');
            } elseif ($status === 'upcoming') {
                $query->where('status', 'open')->where('starts_at', '>', now());
            } elseif ($status === 'past') {
                $query->where('ends_at', '<=', now());
            } elseif ($status === 'full') {
                $query->whereRaw('(SELECT COUNT(*) FROM registrations WHERE registrations.seminar_id = seminars.id AND registrations.status NOT IN (?, ?)) >= seminars.capacity', ['waitlist', 'pending']);
            }
        }

        // Sắp xếp danh sách theo lựa chọn trên giao diện quản trị
        $sort = $request->input('sort', 'starts_at_desc');
        if ($sort === 'starts_at_asc') {
            $query->orderBy('starts_at', 'asc');
        } elseif ($sort === 'registrations_desc') {
            $query->orderByDesc('registrations_count');
        } elseif ($sort === 'title_asc') {
            $query->orderBy('title', 'asc');
        } else {
            $query->orderByDesc('starts_at');
        }

        $seminars = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.seminars.index', compact('seminars', 'categories', 'stats'));
    }

    /**
     * Hiển thị form tạo mới một buổi seminar (gợi ý sẵn thời gian mặc định).
     */
    public function create(): View
    {
        $seminar = new Seminar([
            'capacity' => 50,
            'status' => 'open',
            'starts_at' => now()->addDays(3)->setTime(14, 0),
            'ends_at' => now()->addDays(3)->setTime(16, 30),
            'register_until' => now()->addDays(2)->setTime(23, 59),
        ]);

        $categories = Category::orderBy('name')->get();

        return view('admin.seminars.form', compact('seminar', 'categories'));
    }

    /**
     * Lưu buổi seminar mới tạo vào cơ sở dữ liệu kèm xử lý upload banner & tài liệu.
     */
    public function store(SaveSeminarRequest $request): RedirectResponse
    {
        // Lấy dữ liệu đã được SaveSeminarRequest kiểm tra hợp lệ
        $validated = $request->validated();
        // Loại bỏ các trường file thô / cờ xóa trước khi tạo bản ghi DB
        unset($validated['banner'], $validated['attachment'], $validated['remove_banner'], $validated['remove_attachment']);
        $validated['requires_approval'] = $request->boolean('requires_approval');
        $validated['training_points'] = $validated['training_points'] ?? 3;

        // Lưu ảnh bìa vào disk `public/seminars/banners` nếu có tải lên
        if ($request->hasFile('banner')) {
            $validated['banner_path'] = $request->file('banner')->store('seminars/banners', 'public');
        }

        // Lưu tệp tài liệu đính kèm và giữ lại tên gốc của tệp
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $validated['attachment_path'] = $file->store('seminars/attachments', 'public');
            $validated['attachment_name'] = $file->getClientOriginalName();
        }

        $seminar = Seminar::create($validated + ['created_by' => Auth::id()]);

        ActivityLog::record('seminar.create', "Đã tạo seminar: {$seminar->title}", $seminar);

        $msg = $seminar->isDraft()
            ? 'Đã lưu seminar ở trạng thái bản nháp.'
            : 'Đã tạo và công bố seminar thành công.';

        return redirect()->route('admin.seminars.show', $seminar)->with('ok', $msg);
    }

    /**
     * Hiển thị trang điều hành chi tiết seminar: điểm danh, tìm kiếm người tham dự, đánh giá & Q&A.
     */
    public function show(Request $request, Seminar $seminar): View
    {
        // Nạp toàn bộ thông tin liên quan và các bộ đếm trạng thái đăng ký
        $seminar->load([
            'category',
            'creator',
            'feedbacks.user',
            'questions' => fn ($q) => $q->with('user')->orderByDesc('upvotes')->latest(),
        ])->loadCount([
            'registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending']),
            'registrations as checked_in_count' => fn ($q) => $q->whereNotNull('checked_in_at'),
            'registrations as waitlist_count' => fn ($q) => $q->where('status', 'waitlist'),
            'registrations as pending_count' => fn ($q) => $q->where('status', 'pending'),
            'feedbacks',
            'questions',
        ]);

        // Lọc danh sách người tham dự theo từ khóa (tên, email, MSSV, SĐT)
        $regsQuery = $seminar->registrations()->with('user');

        if ($search = $request->filled('q') ? trim((string) $request->input('q')) : null) {
            $regsQuery->whereHas('user', function ($u) use ($search) {
                $u->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Lọc theo trạng thái điểm danh hoặc hàng chờ/chờ duyệt
        if ($request->input('attendance') === 'checked_in') {
            $regsQuery->whereNotNull('checked_in_at');
        } elseif ($request->input('attendance') === 'not_checked_in') {
            $regsQuery->whereNull('checked_in_at')->whereNotIn('status', ['waitlist', 'pending']);
        } elseif ($request->input('attendance') === 'waitlist') {
            $regsQuery->where('status', 'waitlist');
        } elseif ($request->input('attendance') === 'pending') {
            $regsQuery->where('status', 'pending');
        }

        // Phân trang 25 người tham dự mỗi trang để giữ DOM nhẹ khi hội thảo đông người
        $regs = $regsQuery->latest()->paginate(25)->withQueryString();
        $checkedInCount = $seminar->checkedInCount();

        return view('admin.seminars.show', compact('seminar', 'regs', 'checkedInCount'));
    }

    /**
     * Xóa tệp tin trên disk `public` nếu không còn buổi seminar nào khác đang dùng chung đường dẫn đó.
     */
    private function deletePublicFileIfUnshared(?string $path, int $seminarId): void
    {
        if (! $path) {
            return;
        }

        $stillReferenced = Seminar::where('id', '!=', $seminarId)
            ->where(function ($query) use ($path): void {
                $query->where('banner_path', $path)
                    ->orWhere('attachment_path', $path);
            })
            ->exists();

        if (! $stillReferenced) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Sao chép tệp tin sang đường dẫn UUID mới khi nhân bản seminar để tránh dùng chung file giữa 2 buổi.
     */
    private function copyPublicFile(?string $sourcePath, string $directory): ?string
    {
        if (! $sourcePath || ! Storage::disk('public')->exists($sourcePath)) {
            return null;
        }

        $extension = pathinfo($sourcePath, PATHINFO_EXTENSION);
        $newPath = $directory.'/'.Str::uuid().($extension !== '' ? '.'.$extension : '');
        Storage::disk('public')->copy($sourcePath, $newPath);

        return $newPath;
    }

    /**
     * Hiển thị form chỉnh sửa thông tin một buổi seminar.
     */
    public function edit(Seminar $seminar): View
    {
        $seminar->loadCount([
            'registrations',
            'registrations as active_registrations_count' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending']),
        ]);
        $categories = Category::orderBy('name')->get();

        return view('admin.seminars.form', compact('seminar', 'categories'));
    }

    /**
     * Cập nhật thông tin seminar và tự động đôn danh sách chờ lên chính thức nếu vừa tăng sức chứa.
     */
    public function update(SaveSeminarRequest $request, Seminar $seminar): RedirectResponse
    {
        $validated = $request->validated();
        unset($validated['banner'], $validated['attachment'], $validated['remove_banner'], $validated['remove_attachment']);
        $validated['requires_approval'] = $request->boolean('requires_approval');
        $validated['training_points'] = $validated['training_points'] ?? ($seminar->training_points ?? 3);

        // Xử lý thay mới hoặc xóa ảnh bìa cũ
        if ($request->hasFile('banner')) {
            $this->deletePublicFileIfUnshared($seminar->banner_path, $seminar->id);
            $validated['banner_path'] = $request->file('banner')->store('seminars/banners', 'public');
        } elseif ($request->boolean('remove_banner') && $seminar->banner_path) {
            $this->deletePublicFileIfUnshared($seminar->banner_path, $seminar->id);
            $validated['banner_path'] = null;
        }

        // Xử lý thay mới hoặc xóa tài liệu đính kèm cũ
        if ($request->hasFile('attachment')) {
            $this->deletePublicFileIfUnshared($seminar->attachment_path, $seminar->id);
            $file = $request->file('attachment');
            $validated['attachment_path'] = $file->store('seminars/attachments', 'public');
            $validated['attachment_name'] = $file->getClientOriginalName();
        } elseif ($request->boolean('remove_attachment') && $seminar->attachment_path) {
            $this->deletePublicFileIfUnshared($seminar->attachment_path, $seminar->id);
            $validated['attachment_path'] = null;
            $validated['attachment_name'] = null;
        }

        $promotedRegistrations = collect();

        // Cập nhật DB an toàn và tự động đôn ứng viên trong waitlist nếu phát sinh thêm chỗ trống
        DB::transaction(function () use ($seminar, $validated, &$promotedRegistrations) {
            $lockedSeminar = Seminar::lockForUpdate()->findOrFail($seminar->id);
            $lockedSeminar->update($validated);

            if ($lockedSeminar->status === 'open') {
                $openSlots = $lockedSeminar->capacity - $lockedSeminar->activeRegistrations()->count();
                if ($openSlots > 0) {
                    $candidates = $lockedSeminar->waitlistedRegistrations()
                        ->with('user')
                        ->oldest()
                        ->limit($openSlots)
                        ->get();

                    foreach ($candidates as $candidate) {
                        $candidate->update(['status' => 'registered']);
                        $promotedRegistrations->push($candidate);
                    }
                }
            }
        });

        $seminar->refresh();

        // Gửi email thông báo cho từng sinh viên vừa được đôn lên chính thức
        foreach ($promotedRegistrations as $promoted) {
            $promoted->setRelation('seminar', $seminar);
            if ($promoted->user?->email) {
                Mail::to($promoted->user->email)->send(new WaitlistPromotedMail($promoted));
            }
        }

        ActivityLog::record('seminar.update', "Đã cập nhật thông tin seminar: {$seminar->title}", $seminar);

        $msg = 'Đã cập nhật thông tin seminar.';
        if ($promotedRegistrations->isNotEmpty()) {
            $msg .= " Đã tự động chuyển {$promotedRegistrations->count()} sinh viên từ danh sách chờ lên chính thức.";
        }

        return redirect()->route('admin.seminars.show', $seminar)->with('ok', $msg);
    }

    /**
     * Xóa hoàn toàn một buổi seminar và dọn file đính kèm/banner không còn dùng chung.
     */
    public function destroy(Seminar $seminar): RedirectResponse
    {
        $title = $seminar->title;
        $bannerPath = $seminar->banner_path;
        $attachmentPath = $seminar->attachment_path;
        $seminarId = $seminar->id;

        $seminar->delete();

        $this->deletePublicFileIfUnshared($bannerPath, $seminarId);
        $this->deletePublicFileIfUnshared($attachmentPath, $seminarId);

        ActivityLog::record('seminar.delete', "Đã xóa seminar: {$title}");

        return redirect()->route('admin.seminars.index')->with('ok', 'Đã xóa seminar thành công.');
    }

    /**
     * Chuyển nhanh trạng thái seminar giữa Đang mở (`open`) và Đã hủy (`cancelled`).
     */
    public function toggleStatus(Seminar $seminar): RedirectResponse
    {
        $newStatus = $seminar->status === 'open' ? 'cancelled' : 'open';
        $seminar->update(['status' => $newStatus]);

        $statusLabel = $newStatus === 'open' ? 'Đang mở cho đăng ký' : 'Đã hủy buổi seminar';
        ActivityLog::record('seminar.toggle_status', "Đã đổi trạng thái seminar '{$seminar->title}' sang: {$statusLabel}", $seminar);

        return back()->with('ok', "Đã cập nhật trạng thái seminar thành: {$statusLabel}.");
    }

    /**
     * Nhân bản một buổi seminar sẵn có thành Bản nháp (`draft`) mới để Ban tổ chức chỉnh sửa nhanh.
     */
    public function duplicate(Seminar $seminar): RedirectResponse
    {
        // Sao chép dữ liệu sang bản ghi mới (bỏ qua timestamps cũ)
        $cloned = $seminar->replicate([
            'created_at',
            'updated_at',
        ]);

        // Đặt tiêu đề kèm "(Bản sao)", trạng thái bản nháp và tách file upload riêng
        $cloned->title = Str::limit($seminar->title.' (Bản sao)', 200, '');
        $cloned->status = 'draft';
        $cloned->created_by = Auth::id();
        $cloned->banner_path = $this->copyPublicFile($seminar->banner_path, 'seminars/banners');
        $cloned->attachment_path = $this->copyPublicFile($seminar->attachment_path, 'seminars/attachments');
        if (! $cloned->attachment_path) {
            $cloned->attachment_name = null;
        }
        // Dời lịch mặc định sang tuần kế tiếp
        $cloned->starts_at = now()->addDays(7)->setTime(14, 0);
        $cloned->ends_at = now()->addDays(7)->setTime(16, 30);
        $cloned->register_until = now()->addDays(6)->setTime(23, 59);
        $cloned->save();

        ActivityLog::record('seminar.duplicate', "Đã nhân bản seminar: {$cloned->title}", $cloned);

        return redirect()->route('admin.seminars.edit', $cloned)->with('ok', 'Đã nhân bản seminar ở trạng thái Bản nháp. Hãy chỉnh sửa thời gian, nội dung và chuyển sang Đã công bố khi sẵn sàng.');
    }

    /**
     * Xuất danh sách người tham dự của một buổi seminar ra file CSV (chuẩn UTF-8 BOM cho Excel).
     */
    public function export(Seminar $seminar): StreamedResponse
    {
        $seminar->load('registrations.user');
        $fileName = 'danh-sach-tham-du-seminar-'.Str::slug($seminar->title).'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($seminar) {
            $handle = fopen('php://output', 'w');
            // Ghi UTF-8 BOM để Excel hiển thị đúng chữ tiếng Việt có dấu
            fwrite($handle, "\xEF\xBB\xBF");

            // Dòng tiêu đề các cột
            fputcsv($handle, [
                'STT',
                'Họ và tên',
                'Mã số SV / CB',
                'Email',
                'Số điện thoại',
                'Thời gian đăng ký',
                'Trạng thái điểm danh',
                'Thời gian điểm danh vào',
                'Thời gian check-out',
            ]);

            foreach ($seminar->registrations as $index => $reg) {
                if ($reg->isCheckedIn()) {
                    $statusLabel = 'Đã điểm danh';
                } elseif ($reg->isPendingApproval()) {
                    $statusLabel = 'Chờ phê duyệt';
                } elseif ($reg->isWaitlisted()) {
                    $statusLabel = 'Danh sách chờ';
                } else {
                    $statusLabel = 'Chưa điểm danh';
                }

                $phone = trim((string) ($reg->user->phone ?? ''));
                fputcsv($handle, [
                    $index + 1,
                    $reg->user->name ?? '',
                    $reg->user->student_code ?? '',
                    $reg->user->email ?? '',
                    $phone !== '' ? '="'.str_replace('"', '', $phone).'"' : '',
                    $reg->created_at ? $reg->created_at->format('d/m/Y H:i') : '',
                    $statusLabel,
                    $reg->checked_in_at ? $reg->checked_in_at->format('d/m/Y H:i') : '',
                    $reg->checked_out_at ? $reg->checked_out_at->format('d/m/Y H:i') : '',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Hiển thị trang phiếu điểm danh bản in khổ A4 cho Ban tổ chức.
     */
    public function print(Seminar $seminar): View
    {
        $seminar->load('category', 'creator')->loadCount([
            'registrations' => fn ($q) => $q->whereNotIn('status', ['waitlist', 'pending']),
        ]);
        $regs = $seminar->activeRegistrations()->with('user')->orderBy('created_at')->get();

        return view('admin.seminars.print', compact('seminar', 'regs'));
    }
}
