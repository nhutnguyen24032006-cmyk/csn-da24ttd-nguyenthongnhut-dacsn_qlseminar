<?php

use App\Http\Controllers\Seminars\SeminarController;
use App\Http\Controllers\Seminars\StudentActivityController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Nhóm Route Công khai & Hoạt động Sinh viên
|--------------------------------------------------------------------------
*/

// Truy cập công khai (không bắt buộc đăng nhập)
Route::get('/', [SeminarController::class, 'index'])->name('home'); // Trang chào mừng (khách) hoặc danh sách seminar (đã đăng nhập)
Route::get('/seminars', [SeminarController::class, 'browse'])->name('seminars.index'); // Lịch hội thảo & bộ lọc công khai cho cả khách và thành viên
Route::get('/verify-certificate', [StudentActivityController::class, 'verifyCertificate'])->middleware('throttle:60,1')->name('seminars.verify-certificate'); // Tra cứu mã chứng nhận CERT
Route::get('/seminars/{seminar}', [SeminarController::class, 'show'])->name('seminars.show'); // Xem chi tiết seminar, agenda & Q&A
Route::get('/seminars/{seminar}/calendar.ics', [SeminarController::class, 'calendar'])->name('seminars.calendar'); // Tải file lịch .ics

// Thao tác dành cho người dùng đã đăng nhập
Route::middleware('auth')->group(function () {
    // Quản lý vé tham dự & bảng kê ĐRL cá nhân
    Route::get('/my-seminars', [SeminarController::class, 'mySeminars'])->name('seminars.my'); // Trang Seminar của tôi & vé QR
    Route::get('/my-seminars/transcript', [StudentActivityController::class, 'transcript'])->name('seminars.transcript'); // In bảng kê ĐRL A4

    // Đăng ký, hủy giữ chỗ và nhận Giấy chứng nhận
    Route::post('/seminars/{seminar}/register', [SeminarController::class, 'register'])->name('seminars.register'); // Đăng ký tham dự / vào hàng chờ
    Route::delete('/seminars/{seminar}/register', [SeminarController::class, 'cancel'])->name('seminars.cancel'); // Hủy đăng ký trước giờ diễn ra
    Route::get('/seminars/{seminar}/certificate', [StudentActivityController::class, 'certificate'])->name('seminars.certificate'); // Tải/in giấy chứng nhận PDF

    // Tương tác sau/trong hội thảo: Đánh giá sao & Hỏi đáp trực tiếp (Q&A)
    Route::post('/seminars/{seminar}/feedback', [StudentActivityController::class, 'storeFeedback'])->middleware('throttle:30,1')->name('seminars.feedback.store'); // Gửi đánh giá & góp ý
    Route::post('/seminars/{seminar}/questions', [StudentActivityController::class, 'storeQuestion'])->middleware('throttle:30,1')->name('seminars.questions.store'); // Đặt câu hỏi cho diễn giả
    Route::post('/seminars/{seminar}/questions/{question}/upvote', [StudentActivityController::class, 'upvoteQuestion'])->middleware('throttle:30,1')->name('seminars.questions.upvote'); // Bình chọn câu hỏi hay
    Route::post('/seminars/{seminar}/questions/{question}/answer', [StudentActivityController::class, 'answerQuestion'])->name('seminars.questions.answer'); // BTC phản hồi câu hỏi
    Route::delete('/seminars/{seminar}/questions/{question}', [StudentActivityController::class, 'destroyQuestion'])->name('seminars.questions.destroy'); // Xóa câu hỏi
});
