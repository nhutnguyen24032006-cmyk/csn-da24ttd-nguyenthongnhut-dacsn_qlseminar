<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Lệnh Artisan tùy chỉnh & Lịch chạy tự động (Scheduler)
|--------------------------------------------------------------------------
*/

// Lệnh mẫu mặc định của Laravel
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Hiển thị một câu trích dẫn truyền cảm hứng');

// Tự động chạy lệnh gửi email nhắc lịch 24h mỗi giờ một lần (không chồng chéo tiến trình trong 30 phút)
Schedule::command('seminars:send-reminders')->hourly()->withoutOverlapping(30);
