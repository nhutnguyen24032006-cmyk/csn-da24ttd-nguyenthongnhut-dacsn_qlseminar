<?php

namespace App\Console\Commands;

use App\Mail\SeminarReminderMail;
use App\Models\Registration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Lệnh Artisan chạy định kỳ (Scheduler) để gửi email nhắc lịch trước giờ diễn ra 24 giờ.
 */
class SendSeminarReminders extends Command
{
    /** Tên lệnh chạy qua CLI: `php artisan seminars:send-reminders`. */
    protected $signature = 'seminars:send-reminders';

    /** Mô tả công dụng của lệnh khi liệt kê `php artisan list`. */
    protected $description = 'Gửi email nhắc lịch cho người tham dự trước khi seminar bắt đầu trong vòng 24 giờ';

    /**
     * Thực thi tìm các vé chưa gửi nhắc lịch cho seminar sắp diễn ra trong 24h tới và gửi email.
     */
    public function handle(): int
    {
        // Xác định khung thời gian từ hiện tại đến 24 giờ tới
        $from = now();
        $to = now()->addHours(24);

        // Lấy các lượt đã đăng ký chính thức, chưa gửi email nhắc và thuộc seminar đang mở trong khung giờ trên
        $registrations = Registration::with(['user', 'seminar'])
            ->where('status', 'registered')
            ->whereNull('reminder_sent_at')
            ->whereHas('seminar', function ($query) use ($from, $to) {
                $query->where('status', 'open')
                    ->whereBetween('starts_at', [$from, $to]);
            })
            ->get();

        $sentCount = 0;

        foreach ($registrations as $registration) {
            // Bỏ qua nếu không có địa chỉ email hợp lệ
            if (! $registration->user || ! $registration->user->email) {
                continue;
            }

            // Gửi email nhắc lịch và đánh dấu thời điểm đã gửi để không gửi trùng
            Mail::to($registration->user->email)->send(new SeminarReminderMail($registration));
            $registration->update(['reminder_sent_at' => now()]);
            $sentCount++;
        }

        $this->info("Đã gửi {$sentCount} email nhắc lịch seminar.");

        return self::SUCCESS;
    }
}
