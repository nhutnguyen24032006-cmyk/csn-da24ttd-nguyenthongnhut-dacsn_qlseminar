<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    /**
     * Mark an attendee as checked in.
     */
    public function checkIn(Seminar $seminar, Registration $registration): RedirectResponse
    {
        abort_unless($registration->seminar_id === $seminar->id, 404);

        $registration->checkIn();
        $name = $registration->user->name ?? 'Người tham dự';

        return back()->with('ok', "Đã điểm danh thành công cho {$name}.");
    }

    /**
     * Undo check-in for an attendee.
     */
    public function undoCheckIn(Seminar $seminar, Registration $registration): RedirectResponse
    {
        abort_unless($registration->seminar_id === $seminar->id, 404);

        $registration->undoCheckIn();
        $name = $registration->user->name ?? 'Người tham dự';

        return back()->with('ok', "Đã hủy điểm danh cho {$name}.");
    }

    /**
     * Quick check-in by student code or email.
     */
    public function quickCheckIn(Request $request, Seminar $seminar): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => 'required|string|max:150',
        ]);

        $identifier = trim($validated['identifier']);

        $user = User::where('student_code', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $user) {
            return back()->with('err', "Không tìm thấy người tham dự nào có mã SV hoặc email: '{$identifier}'.");
        }

        $registration = $seminar->registrations()->where('user_id', $user->id)->first();

        if (! $registration) {
            return back()->with('err', "Người dùng {$user->name} ({$user->email}) chưa đăng ký tham gia seminar này.");
        }

        if ($registration->isCheckedIn()) {
            $time = $registration->checked_in_at ? $registration->checked_in_at->format('H:i d/m/Y') : 'trước đó';

            return back()->with('err', "{$user->name} đã được điểm danh vào lúc {$time}.");
        }

        $registration->checkIn();
        $codeInfo = $user->student_code ? " (MSSV: {$user->student_code})" : '';

        return back()->with('ok', "✓ Đã điểm danh thành công cho: {$user->name}{$codeInfo}!");
    }

    /**
     * Manually add an attendee to the seminar by admin.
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

        if ($seminar->registrations()->where('user_id', $user->id)->exists()) {
            return back()->with('err', "Người dùng {$user->name} ({$user->email}) đã có trong danh sách đăng ký.");
        }

        $reg = $seminar->registrations()->create([
            'user_id' => $user->id,
            'status' => 'registered',
        ]);

        if ($request->boolean('check_in_now')) {
            $reg->checkIn();
        }

        return back()->with('ok', "Đã thêm người tham dự {$user->name} vào buổi seminar thành công.");
    }

    /**
     * Remove an attendee registration from the seminar.
     */
    public function destroy(Seminar $seminar, Registration $registration): RedirectResponse
    {
        abort_unless($registration->seminar_id === $seminar->id, 404);

        $name = $registration->user->name ?? 'Người tham dự';
        $registration->delete();

        return back()->with('ok', "Đã xóa lượt đăng ký của {$name}.");
    }
}
