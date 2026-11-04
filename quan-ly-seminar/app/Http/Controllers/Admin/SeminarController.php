<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SeminarController extends Controller
{
    /**
     * Validation rules for creating or updating a seminar.
     *
     * @return array<string, string>
     */
    private function rules(?Seminar $seminar = null): array
    {
        $minCapacity = $seminar ? max(1, $seminar->registrations()->count()) : 1;

        return [
            'title' => 'required|string|max:200',
            'category_id' => 'nullable|exists:categories,id',
            'speaker' => 'required|string|max:150',
            'location' => 'required|string|max:150',
            'description' => 'required|string',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'register_until' => 'required|date|before_or_equal:starts_at',
            'capacity' => "required|integer|min:{$minCapacity}|max:5000",
            'status' => 'required|in:open,cancelled',
        ];
    }

    /**
     * Display a listing of seminars with filtering, search, and global statistics.
     */
    public function index(Request $request): View
    {
        $stats = [
            'total' => Seminar::count(),
            'open' => Seminar::where('status', 'open')->count(),
            'registrations' => Registration::count(),
            'checked_in' => Registration::whereNotNull('checked_in_at')->count(),
            'cancelled' => Seminar::where('status', 'cancelled')->count(),
        ];

        $query = Seminar::with('category')->withCount('registrations');

        if ($search = $request->filled('q') ? trim((string) $request->input('q')) : null) {
            $query->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('speaker', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'open') {
                $query->where('status', 'open');
            } elseif ($status === 'cancelled') {
                $query->where('status', 'cancelled');
            } elseif ($status === 'upcoming') {
                $query->where('status', 'open')->where('starts_at', '>', now());
            } elseif ($status === 'past') {
                $query->where('ends_at', '<=', now());
            } elseif ($status === 'full') {
                $query->whereRaw('(SELECT COUNT(*) FROM registrations WHERE registrations.seminar_id = seminars.id) >= seminars.capacity');
            }
        }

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

        return view('admin.index', compact('seminars', 'categories', 'stats'));
    }

    /**
     * Show the form for creating a new seminar.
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

        return view('admin.form', compact('seminar', 'categories'));
    }

    /**
     * Store a newly created seminar in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $seminar = Seminar::create($validated + ['created_by' => Auth::id()]);

        return redirect()->route('admin.seminars.show', $seminar)->with('ok', 'Đã tạo và công bố seminar thành công.');
    }

    /**
     * Display the specified seminar with attendee management and quick search.
     */
    public function show(Request $request, Seminar $seminar): View
    {
        $seminar->load('category', 'creator')->loadCount('registrations');

        $regsQuery = $seminar->registrations()->with('user');

        if ($search = $request->filled('q') ? trim((string) $request->input('q')) : null) {
            $regsQuery->whereHas('user', function ($u) use ($search) {
                $u->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->input('attendance') === 'checked_in') {
            $regsQuery->whereNotNull('checked_in_at');
        } elseif ($request->input('attendance') === 'not_checked_in') {
            $regsQuery->whereNull('checked_in_at');
        }

        $regs = $regsQuery->latest()->get();
        $checkedInCount = $seminar->checkedInCount();

        return view('admin.show', compact('seminar', 'regs', 'checkedInCount'));
    }

    /**
     * Show the form for editing the specified seminar.
     */
    public function edit(Seminar $seminar): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.form', compact('seminar', 'categories'));
    }

    /**
     * Update the specified seminar in storage.
     */
    public function update(Request $request, Seminar $seminar): RedirectResponse
    {
        $validated = $request->validate($this->rules($seminar));
        $seminar->update($validated);

        return redirect()->route('admin.seminars.show', $seminar)->with('ok', 'Đã cập nhật thông tin seminar.');
    }

    /**
     * Remove the specified seminar from storage.
     */
    public function destroy(Seminar $seminar): RedirectResponse
    {
        $seminar->delete();

        return redirect()->route('admin.seminars.index')->with('ok', 'Đã xóa seminar thành công.');
    }

    /**
     * Toggle the seminar status between open and cancelled.
     */
    public function toggleStatus(Seminar $seminar): RedirectResponse
    {
        $newStatus = $seminar->status === 'open' ? 'cancelled' : 'open';
        $seminar->update(['status' => $newStatus]);

        $statusLabel = $newStatus === 'open' ? 'Đang mở cho đăng ký' : 'Đã hủy buổi seminar';

        return back()->with('ok', "Đã cập nhật trạng thái seminar thành: {$statusLabel}.");
    }

    /**
     * Duplicate an existing seminar to create a new draft.
     */
    public function duplicate(Seminar $seminar): RedirectResponse
    {
        $cloned = $seminar->replicate([
            'created_at',
            'updated_at',
        ]);

        $cloned->title = Str::limit($seminar->title.' (Bản sao)', 200, '');
        $cloned->status = 'open';
        $cloned->created_by = Auth::id();
        $cloned->starts_at = now()->addDays(7)->setTime(14, 0);
        $cloned->ends_at = now()->addDays(7)->setTime(16, 30);
        $cloned->register_until = now()->addDays(6)->setTime(23, 59);
        $cloned->save();

        return redirect()->route('admin.seminars.edit', $cloned)->with('ok', 'Đã nhân bản seminar. Hãy chỉnh sửa thời gian và nội dung phù hợp.');
    }

    /**
     * Export attendees list to a UTF-8 CSV with Excel BOM.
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
            // Write UTF-8 BOM so Excel opens Vietnamese characters properly
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Row
            fputcsv($handle, [
                'STT',
                'Họ và tên',
                'Mã số SV / CB',
                'Email',
                'Số điện thoại',
                'Thời gian đăng ký',
                'Trạng thái điểm danh',
                'Thời gian điểm danh',
            ]);

            foreach ($seminar->registrations as $index => $reg) {
                fputcsv($handle, [
                    $index + 1,
                    $reg->user->name ?? '',
                    $reg->user->student_code ?? '',
                    $reg->user->email ?? '',
                    $reg->user->phone ?? '',
                    $reg->created_at ? $reg->created_at->format('d/m/Y H:i') : '',
                    $reg->isCheckedIn() ? 'Đã điểm danh' : 'Chưa điểm danh',
                    $reg->checked_in_at ? $reg->checked_in_at->format('d/m/Y H:i') : '',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Printable view of attendee check-in sheet.
     */
    public function print(Seminar $seminar): View
    {
        $seminar->load('category', 'creator')->loadCount('registrations');
        $regs = $seminar->registrations()->with('user')->orderBy('created_at')->get();

        return view('admin.print', compact('seminar', 'regs'));
    }
}
