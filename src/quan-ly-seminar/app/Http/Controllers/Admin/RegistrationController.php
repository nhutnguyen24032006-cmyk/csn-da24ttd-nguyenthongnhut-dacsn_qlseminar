<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SeminarBulkMail;
use App\Mail\SeminarRegisteredMail;
use App\Mail\WaitlistPromotedMail;
use App\Models\ActivityLog;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller quản lý người tham dự & điểm danh tại buổi seminar:
 * - Check-in / Check-out / Hoàn tác điểm danh & Quét nhanh QR / MSSV / Email
 * - Phê duyệt đăng ký (đơn lẻ & hàng loạt)
 * - Thêm thủ công, Import danh sách từ CSV (tải file mẫu), Gửi email hàng loạt & Xóa lượt đăng ký
 */
class RegistrationController extends Controller
{
    /**
     * Đánh dấu một người tham dự đã điểm danh vào (check-in).
     */
    public function checkIn(Seminar $seminar, Registration $registration): RedirectResponse
    {
        // Đảm bảo lượt đăng ký thuộc đúng seminar đang thao tác
        abort_unless($registration->seminar_id === $seminar->id, 404);

        // Chặn điểm danh nếu vẫn đang trong hàng chờ hoặc chưa được duyệt
        if ($registration->isWaitlisted() || $registration->isPendingApproval()) {
            return back()->with('err', 'Chỉ người tham dự trong danh sách chính thức mới có thể điểm danh.');
        }

        $registration->loadMissing('user');
        $registration->checkIn();
        $name = $registration->user->name ?? 'Người tham dự';

        ActivityLog::record('registration.checkin', "Điểm danh cho {$name} tại seminar '{$seminar->title}'", $registration);

        return back()->with('ok', "Đã điểm danh thành công cho {$name}.");
    }

    /**
     * Hoàn tác trạng thái đã điểm danh của một người tham dự về lại `registered`.
     */
    public function undoCheckIn(Seminar $seminar, Registration $registration): RedirectResponse
    {
        abort_unless($registration->seminar_id === $seminar->id, 404);

        if (! $registration->isCheckedIn()) {
            return back()->with('err', 'Lượt đăng ký này chưa được điểm danh, không thể hoàn tác.');
        }

        $registration->loadMissing('user');
        $registration->undoCheckIn();
        $name = $registration->user->name ?? 'Người tham dự';

        ActivityLog::record('registration.undo_checkin', "Hủy điểm danh của {$name} tại seminar '{$seminar->title}'", $registration);

        return back()->with('ok', "Đã hủy điểm danh cho {$name}.");
    }

    /**
     * Ghi nhận thời điểm người tham dự rời hội trường (check-out).
     */
    public function checkOut(Seminar $seminar, Registration $registration): RedirectResponse
    {
        abort_unless($registration->seminar_id === $seminar->id, 404);

        if (! $registration->isCheckedIn()) {
            return back()->with('err', 'Người tham dự cần được điểm danh vào (check-in) trước khi check-out.');
        }

        $registration->loadMissing('user');
        $registration->checkOut();
        $name = $registration->user->name ?? 'Người tham dự';

        ActivityLog::record('registration.checkout', "Check-out cho {$name} tại seminar '{$seminar->title}'", $registration);

        return back()->with('ok', "Đã ghi nhận giờ ra (check-out) cho {$name}.");
    }

    /**
     * Phê duyệt một yêu cầu đăng ký đang ở trạng thái chờ duyệt (`pending`).
     */
    public function approve(Seminar $seminar, Registration $registration): RedirectResponse
    {
        abort_unless($registration->seminar_id === $seminar->id, 404);

        $result = DB::transaction(function () use ($seminar, $registration) {
            $s = Seminar::lockForUpdate()->findOrFail($seminar->id);
            $lockedReg = $s->registrations()->lockForUpdate()->findOrFail($registration->id);

            if (! $lockedReg->isPendingApproval()) {
                return 'Lượt đăng ký này không ở trạng thái chờ phê duyệt.';
            }

            // Nếu còn chỗ -> chuyển thành chính thức (`registered`), ngược lại đưa vào hàng chờ (`waitlist`)
            $status = $s->activeRegistrations()->count() >= $s->capacity ? 'waitlist' : 'registered';
            $lockedReg->update(['status' => $status]);

            return $lockedReg;
        });

        if (is_string($result)) {
            return back()->with('err', $result);
        }

        $result->load(['user', 'seminar']);
        $name = $result->user->name ?? 'Người tham dự';

        // Gửi email thông báo kết quả phê duyệt tới sinh viên
        if ($result->user?->email) {
            Mail::to($result->user->email)->send(new SeminarRegisteredMail($result));
        }

        ActivityLog::record('registration.approve', "Đã phê duyệt đăng ký của {$name} vào seminar '{$seminar->title}'", $result);

        return back()->with('ok', "Đã phê duyệt đăng ký cho {$name}.");
    }

    /**
     * Phê duyệt toàn bộ các yêu cầu đăng ký đang chờ (`pending`) theo thứ tự thời gian nộp.
     */
    public function approveAll(Seminar $seminar): RedirectResponse
    {
        $approvedList = collect();

        DB::transaction(function () use ($seminar, &$approvedList) {
            $s = Seminar::lockForUpdate()->findOrFail($seminar->id);
            $pendingRegs = $s->registrations()->with('user')->where('status', 'pending')->oldest()->get();
            $activeCount = $s->activeRegistrations()->count();

            foreach ($pendingRegs as $reg) {
                if ($activeCount < $s->capacity) {
                    $reg->update(['status' => 'registered']);
                    $activeCount++;
                } else {
                    $reg->update(['status' => 'waitlist']);
                }
                $approvedList->push($reg);
            }
        });

        if ($approvedList->isEmpty()) {
            return back()->with('err', 'Hiện không có lượt đăng ký nào đang chờ phê duyệt.');
        }

        // Gửi email thông báo cho từng lượt vừa được phê duyệt
        foreach ($approvedList as $reg) {
            $reg->setRelation('seminar', $seminar);
            if ($reg->user?->email) {
                Mail::to($reg->user->email)->send(new SeminarRegisteredMail($reg));
            }
        }

        $count = $approvedList->count();
        ActivityLog::record('registration.approve_all', "Đã phê duyệt hàng loạt {$count} đăng ký của seminar '{$seminar->title}'", $seminar);

        return back()->with('ok', "Đã phê duyệt tất cả {$count} yêu cầu đăng ký đang chờ.");
    }

    /**
     * Tải xuống tệp CSV mẫu (chuẩn UTF-8 BOM) phục vụ chức năng Import danh sách người tham dự.
     */
    public function downloadSampleCsv(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="mau-nhap-danh-sach-seminar.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Họ và tên', 'Email', 'MSSV', 'Số điện thoại']);
            fputcsv($handle, ['Nguyễn Văn Minh', '110124101@st.tvu.edu.vn', '110124101', '0912345101']);
            fputcsv($handle, ['Trần Thị Bích Ngọc', '110124102@st.tvu.edu.vn', '110124102', '0912345102']);
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Điểm danh nhanh thông qua quét mã QR vé (`SEMINAR:<id>:REG:<id>`), nhập MSSV hoặc Email.
     */
    public function quickCheckIn(Request $request, Seminar $seminar): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => 'required|string|max:150',
        ]);

        $identifier = trim($validated['identifier']);
        $registration = null;

        // Nhánh 1: Dữ liệu đầu vào khớp định dạng vé QR điện tử
        if (preg_match('/^SEMINAR:(\d+):REG:(\d+)$/i', $identifier, $matches)) {
            $qrSeminarId = (int) $matches[1];
            $qrRegId = (int) $matches[2];

            // Từ chối nếu vé QR thuộc về một buổi seminar khác
            if ($qrSeminarId !== $seminar->id) {
                return back()->with('err', 'Mã vé QR này không thuộc buổi seminar hiện tại.');
            }

            $registration = $seminar->registrations()->with('user')->find($qrRegId);
            if (! $registration) {
                return back()->with('err', 'Không tìm thấy vé đăng ký hợp lệ cho mã QR này.');
            }
        } else {
            // Nhánh 2: Tìm kiếm theo MSSV hoặc Email của người tham dự
            $matchedRegistrations = $seminar->registrations()
                ->with('user')
                ->whereHas('user', function ($query) use ($identifier) {
                    $query->where('student_code', $identifier)
                        ->orWhere('email', $identifier);
                })
                ->get();

            if ($matchedRegistrations->count() > 1) {
                return back()->with('err', "Có nhiều hơn 1 người tham dự trùng mã '{$identifier}'. Vui lòng điểm danh bằng Email hoặc quét mã QR vé.");
            }

            $registration = $matchedRegistrations->first();

            if (! $registration) {
                // Kiểm tra xem user có tồn tại trong hệ thống nhưng chưa đăng ký buổi này hay không
                $userExists = User::where('student_code', $identifier)
                    ->orWhere('email', $identifier)
                    ->first();

                if (! $userExists) {
                    return back()->with('err', "Không tìm thấy người tham dự nào có mã SV hoặc email: '{$identifier}'.");
                }

                return back()->with('err', "Người dùng {$userExists->name} ({$userExists->email}) chưa đăng ký tham gia seminar này.");
            }
        }

        $user = $registration->user;

        // Không cho phép điểm danh vé đang ở danh sách chờ / chờ duyệt
        if ($registration->isWaitlisted() || $registration->isPendingApproval()) {
            return back()->with('err', "Lượt đăng ký của {$user->name} đang ở trạng thái danh sách chờ hoặc chờ phê duyệt, chưa thể điểm danh.");
        }

        // Tránh điểm danh lại người đã được xác nhận trước đó
        if ($registration->isCheckedIn()) {
            $time = $registration->checked_in_at ? $registration->checked_in_at->format('H:i d/m/Y') : 'trước đó';

            return back()->with('err', "{$user->name} đã được điểm danh vào lúc {$time}.");
        }

        // Thực hiện check-in và ghi nhật ký
        $registration->checkIn();
        $codeInfo = $user->student_code ? " (MSSV: {$user->student_code})" : '';

        ActivityLog::record('registration.quick_checkin', "Điểm danh nhanh cho {$user->name}{$codeInfo} tại seminar '{$seminar->title}'", $registration);

        return back()->with('ok', "✓ Đã điểm danh thành công cho: {$user->name}{$codeInfo}!");
    }

    /**
     * Ghi danh thủ công một người tham dự vào seminar (tự động tạo tài khoản nếu email mới).
     */
    public function store(Request $request, Seminar $seminar): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'student_code' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:15',
            'check_in_now' => 'nullable|boolean',
        ]);

        $checkInNow = $request->boolean('check_in_now');

        $result = DB::transaction(function () use ($seminar, $validated, $checkInNow) {
            $lockedSeminar = Seminar::lockForUpdate()->findOrFail($seminar->id);

            // Chặn ghi danh thêm khi seminar đã đạt giới hạn sức chứa
            if ($lockedSeminar->activeRegistrations()->count() >= $lockedSeminar->capacity) {
                return 'Seminar đã đạt sức chứa tối đa. Vui lòng tăng sức chứa trước khi ghi danh thêm.';
            }

            // Tìm tài khoản theo email; nếu chưa có thì tạo tài khoản mới với mật khẩu ngẫu nhiên
            $user = User::where('email', $validated['email'])->first();

            if (! $user) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'student_code' => $validated['student_code'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'role' => 'user',
                    'password' => Hash::make(Str::random(16)),
                ]);
            } else {
                // Bổ sung MSSV hoặc SĐT nếu tài khoản cũ chưa cập nhật
                $updates = [];
                if (empty($user->student_code) && ! empty($validated['student_code'])) {
                    $updates['student_code'] = $validated['student_code'];
                }
                if (empty($user->phone) && ! empty($validated['phone'])) {
                    $updates['phone'] = $validated['phone'];
                }
                if (! empty($updates)) {
                    $user->update($updates);
                }
            }

            // Tránh trùng đăng ký
            if ($lockedSeminar->registrations()->where('user_id', $user->id)->exists()) {
                return "Người dùng {$user->name} ({$user->email}) đã có trong danh sách đăng ký.";
            }

            $reg = $lockedSeminar->registrations()->create([
                'user_id' => $user->id,
                'status' => 'registered',
            ]);

            // Đánh dấu điểm danh ngay nếu người thao tác tích chọn ô "Điểm danh ngay"
            if ($checkInNow) {
                $reg->checkIn();
            }

            return $reg;
        });

        if (is_string($result)) {
            return back()->with('err', $result);
        }

        $result->load(['user', 'seminar']);
        $user = $result->user;
        if ($user?->email) {
            Mail::to($user->email)->send(new SeminarRegisteredMail($result));
        }

        ActivityLog::record('registration.create', "Ghi danh thủ công {$user->name} ({$user->email}) vào seminar '{$seminar->title}'", $result);

        return back()->with('ok', "Đã thêm người tham dự {$user->name} vào buổi seminar thành công.");
    }

    /**
     * Nhập hàng loạt danh sách người tham dự từ file CSV.
     */
    public function import(Request $request, Seminar $seminar): RedirectResponse
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
            'check_in_imported' => 'nullable|boolean',
        ], [
            'csv_file.required' => 'Vui lòng chọn file CSV cần nhập.',
            'csv_file.mimes' => 'File tải lên phải có định dạng .csv hoặc .txt.',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');
        if (! $handle) {
            return back()->with('err', 'Không thể đọc file CSV.');
        }

        $parsedRows = [];
        $seenEmails = [];
        $skipped = 0;
        $rowNumber = 0;

        // Bước 1: Đọc toàn bộ tệp CSV vào bộ nhớ, lọc dòng trống / tiêu đề / email trùng ngay trong tệp
        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;
            if (empty($row) || (count($row) === 1 && trim((string) $row[0]) === '')) {
                continue;
            }

            // Loại bỏ ký tự UTF-8 BOM ở đầu ô đầu tiên (nếu có)
            $firstCell = preg_replace('/^\xEF\xBB\xBF/', '', trim((string) ($row[0] ?? '')));

            // Bỏ qua dòng tiêu đề ở hàng đầu tiên (tránh lọc nhầm tên sinh viên như "Nguyễn Văn Thọ")
            $firstLower = mb_strtolower($firstCell);
            $secondLower = mb_strtolower(trim((string) ($row[1] ?? '')));
            if ($rowNumber === 1 && ! filter_var($secondLower, FILTER_VALIDATE_EMAIL) && (
                str_contains($firstLower, 'họ tên')
                || str_contains($firstLower, 'họ và tên')
                || str_contains($firstLower, 'name')
                || $firstLower === 'stt'
                || str_contains($secondLower, 'email')
            )) {
                continue;
            }

            $name = $firstCell;
            $email = trim((string) ($row[1] ?? ''));
            $emailKey = strtolower($email);
            $studentCode = trim((string) ($row[2] ?? '')) ?: null;
            $phone = trim((string) ($row[3] ?? '')) ?: null;

            // Bỏ qua dòng thiếu tên, email sai định dạng, vượt độ dài cột hoặc trùng email ngay trong cùng file CSV
            if (
                $name === ''
                || ! filter_var($email, FILTER_VALIDATE_EMAIL)
                || isset($seenEmails[$emailKey])
                || mb_strlen($name) > 100
                || strlen($email) > 150
                || ($studentCode !== null && mb_strlen($studentCode) > 20)
                || ($phone !== null && mb_strlen($phone) > 15)
            ) {
                $skipped++;

                continue;
            }

            $seenEmails[$emailKey] = true;
            $parsedRows[] = [
                'name' => $name,
                'email' => $email,
                'email_key' => $emailKey,
                'student_code' => $studentCode,
                'phone' => $phone,
            ];
        }

        fclose($handle);

        $added = 0;
        $checkInNow = $request->boolean('check_in_imported');

        // Bước 2: Nạp trước user & lượt đăng ký hiện có rồi ghi hàng loạt trong transaction (tránh N+1 query)
        if ($parsedRows !== []) {
            $emailKeys = array_column($parsedRows, 'email_key');
            $existingUsers = collect();
            foreach (array_chunk($emailKeys, 500) as $emailChunk) {
                $placeholders = implode(',', array_fill(0, count($emailChunk), '?'));
                User::whereRaw("LOWER(email) IN ({$placeholders})", $emailChunk)
                    ->get()
                    ->each(function (User $u) use ($existingUsers): void {
                        $existingUsers->put(strtolower($u->email), $u);
                    });
            }

            DB::transaction(function () use ($seminar, $parsedRows, $existingUsers, $checkInNow, &$added, &$skipped): void {
                $lockedSeminar = Seminar::lockForUpdate()->findOrFail($seminar->id);
                $registeredUserIds = $lockedSeminar->registrations()->pluck('user_id')->flip();
                $activeCount = $lockedSeminar->activeRegistrations()->count();
                $now = now();

                foreach ($parsedRows as $item) {
                    $user = $existingUsers->get($item['email_key']);
                    if (! $user) {
                        $user = User::create([
                            'name' => $item['name'],
                            'email' => $item['email'],
                            'student_code' => $item['student_code'],
                            'phone' => $item['phone'],
                            'role' => 'user',
                            'password' => Hash::make(Str::random(16)),
                        ]);
                        $existingUsers->put($item['email_key'], $user);
                    }

                    // Bỏ qua nếu người dùng đã đăng ký buổi seminar này trước đó
                    if ($registeredUserIds->has($user->id)) {
                        $skipped++;

                        continue;
                    }

                    // Nếu đã hết chỗ chính thức -> tự động đưa vào hàng chờ
                    $isWaitlist = $activeCount >= $lockedSeminar->capacity;
                    $status = $isWaitlist ? 'waitlist' : ($checkInNow ? 'attended' : 'registered');

                    $lockedSeminar->registrations()->create([
                        'user_id' => $user->id,
                        'status' => $status,
                        'checked_in_at' => (! $isWaitlist && $checkInNow) ? $now : null,
                    ]);

                    $registeredUserIds->put($user->id, true);
                    if (! $isWaitlist) {
                        $activeCount++;
                    }
                    $added++;
                }
            });
        }

        ActivityLog::record('registration.import', "Import CSV cho seminar '{$seminar->title}': thêm {$added}, bỏ qua {$skipped}", $seminar);

        return back()->with('ok', "Đã import thành công {$added} người tham dự (bỏ qua {$skipped} dòng trùng hoặc không hợp lệ).");
    }

    /**
     * Gửi email thông báo hàng loạt tới nhóm người tham dự đã chọn (chính thức / tất cả / đã check-in / hàng chờ).
     */
    public function sendBulkEmail(Request $request, Seminar $seminar): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:180',
            'message' => 'required|string|max:5000',
            'recipient_group' => 'required|in:all,official,checked_in,waitlist',
        ], [
            'subject.required' => 'Vui lòng nhập tiêu đề email.',
            'message.required' => 'Vui lòng nhập nội dung thông báo.',
        ]);

        // Lọc đúng tập người nhận theo nhóm đối tượng
        $query = $seminar->registrations()->with('user');

        if ($validated['recipient_group'] === 'official') {
            $query->whereNotIn('status', ['waitlist', 'pending']);
        } elseif ($validated['recipient_group'] === 'checked_in') {
            $query->whereNotNull('checked_in_at');
        } elseif ($validated['recipient_group'] === 'waitlist') {
            $query->where('status', 'waitlist');
        }

        $registrations = $query->get();
        $sent = 0;

        foreach ($registrations as $reg) {
            if (! $reg->user?->email) {
                continue;
            }

            Mail::to($reg->user->email)->send(new SeminarBulkMail(
                $seminar,
                $validated['subject'],
                $validated['message'],
                $reg->user->name
            ));
            $sent++;
        }

        ActivityLog::record('seminar.bulk_email', "Đã gửi email hàng loạt '{$validated['subject']}' tới {$sent} người của seminar '{$seminar->title}'", $seminar);

        return back()->with('ok', "Đã gửi email thông báo tới {$sent} người tham dự.");
    }

    /**
     * Xóa lượt đăng ký khỏi seminar và tự động đôn người đầu hàng chờ lên chính thức nếu trống chỗ.
     */
    public function destroy(Seminar $seminar, Registration $registration): RedirectResponse
    {
        abort_unless($registration->seminar_id === $seminar->id, 404);

        $registration->loadMissing('user');
        $name = $registration->user->name ?? 'Người tham dự';
        $promoted = null;

        DB::transaction(function () use ($seminar, $registration, &$promoted) {
            $s = Seminar::lockForUpdate()->findOrFail($seminar->id);
            $wasOfficial = ! $registration->isWaitlisted() && ! $registration->isPendingApproval();
            $registration->delete();

            // Tự động đôn người đầu tiên trong danh sách chờ nếu vừa giải phóng một suất chính thức
            if ($wasOfficial && $s->activeRegistrations()->count() < $s->capacity) {
                $nextWaitlisted = $s->waitlistedRegistrations()->oldest()->first();
                if ($nextWaitlisted) {
                    $nextWaitlisted->update(['status' => 'registered']);
                    $promoted = $nextWaitlisted;
                }
            }
        });

        if ($promoted) {
            $promoted->load(['user', 'seminar']);
            if ($promoted->user?->email) {
                Mail::to($promoted->user->email)->send(new WaitlistPromotedMail($promoted));
            }
        }

        ActivityLog::record('registration.delete', "Đã xóa đăng ký của {$name} khỏi seminar '{$seminar->title}'", $seminar);

        return back()->with('ok', "Đã xóa lượt đăng ký của {$name}.");
    }
}
