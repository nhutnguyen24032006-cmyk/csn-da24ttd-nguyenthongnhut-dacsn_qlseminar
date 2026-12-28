<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistration;
use App\Http\Controllers\Admin\SeminarController as AdminSeminar;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Nhóm Route Quản trị hệ thống (Admin), Ban tổ chức (Organizer) & Điểm danh (Staff)
|--------------------------------------------------------------------------
*/

// 1. Nhóm chức năng quản trị hệ thống: chỉ dành riêng cho Quản trị viên (role = admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', CheckRole::class.':admin'])->group(function () {
    // Nhật ký hoạt động hệ thống
    Route::get('/logs', [AdminDashboard::class, 'logs'])->name('logs.index');

    // Quản lý danh mục chủ đề chuyên môn
    Route::resource('categories', AdminCategory::class)->except(['create', 'show', 'edit']);

    // Quản lý tài khoản người dùng, phân quyền & khóa/mở khóa
    Route::get('/users', [AdminUser::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUser::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/toggle-role', [AdminUser::class, 'toggleRole'])->name('users.toggle-role');
    Route::patch('/users/{user}/toggle-status', [AdminUser::class, 'toggleStatus'])->name('users.toggle-status');
});

// 2. Nhóm chức năng điều phối seminar & thống kê: Quản trị viên (admin) và Ban tổ chức (organizer)
Route::prefix('admin')->name('admin.')->middleware(['auth', CheckRole::class.':admin,organizer'])->group(function () {
    // Báo cáo thống kê & xuất CSV tổng hợp
    Route::get('/dashboard', [AdminDashboard::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/export-seminars', [AdminDashboard::class, 'exportSeminarsSummary'])->name('dashboard.export-seminars');
    Route::get('/dashboard/export-students', [AdminDashboard::class, 'exportStudentsSummary'])->name('dashboard.export-students');

    // Tạo, sửa, nhân bản, đổi trạng thái và xóa seminar
    Route::get('/seminars/create', [AdminSeminar::class, 'create'])->name('seminars.create');
    Route::post('/seminars', [AdminSeminar::class, 'store'])->name('seminars.store');
    Route::get('/seminars/{seminar}/edit', [AdminSeminar::class, 'edit'])->name('seminars.edit');
    Route::match(['put', 'patch'], '/seminars/{seminar}', [AdminSeminar::class, 'update'])->name('seminars.update');
    Route::delete('/seminars/{seminar}', [AdminSeminar::class, 'destroy'])->name('seminars.destroy');
    Route::patch('/seminars/{seminar}/toggle-status', [AdminSeminar::class, 'toggleStatus'])->name('seminars.toggle-status');
    Route::post('/seminars/{seminar}/duplicate', [AdminSeminar::class, 'duplicate'])->name('seminars.duplicate');

    // Quản lý danh sách tham dự: thêm thủ công, import CSV, duyệt đăng ký & gửi email hàng loạt
    Route::get('/seminars-sample-import.csv', [AdminRegistration::class, 'downloadSampleCsv'])->name('seminars.sample-csv');
    Route::post('/seminars/{seminar}/registrations', [AdminRegistration::class, 'store'])->name('seminars.registrations.store');
    Route::post('/seminars/{seminar}/registrations/import', [AdminRegistration::class, 'import'])->name('seminars.registrations.import');
    Route::post('/seminars/{seminar}/bulk-email', [AdminRegistration::class, 'sendBulkEmail'])->name('seminars.bulk-email');
    Route::post('/seminars/{seminar}/registrations/approve-all', [AdminRegistration::class, 'approveAll'])->name('seminars.registrations.approve-all');
    Route::post('/seminars/{seminar}/registrations/{registration}/approve', [AdminRegistration::class, 'approve'])->name('seminars.registrations.approve');
    Route::delete('/seminars/{seminar}/registrations/{registration}', [AdminRegistration::class, 'destroy'])->name('seminars.registrations.destroy');
});

// 3. Nhóm chức năng vận hành điểm danh hiện trường: Admin, Ban tổ chức (organizer) và CTV (staff)
Route::prefix('admin')->name('admin.')->middleware(['auth', CheckRole::class.':admin,organizer,staff'])->group(function () {
    // Xem danh sách, chi tiết điều phối, xuất CSV & in phiếu điểm danh giấy
    Route::get('/seminars', [AdminSeminar::class, 'index'])->name('seminars.index');
    Route::get('/seminars/{seminar}', [AdminSeminar::class, 'show'])->name('seminars.show');
    Route::get('/seminars/{seminar}/export', [AdminSeminar::class, 'export'])->name('seminars.export');
    Route::get('/seminars/{seminar}/print', [AdminSeminar::class, 'print'])->name('seminars.print');

    // Quét QR / nhập MSSV điểm danh nhanh, check-in, check-out & hoàn tác
    Route::post('/seminars/{seminar}/quick-checkin', [AdminRegistration::class, 'quickCheckIn'])->name('seminars.quick-checkin');
    Route::post('/seminars/{seminar}/registrations/{registration}/checkin', [AdminRegistration::class, 'checkIn'])->name('seminars.registrations.checkin');
    Route::post('/seminars/{seminar}/registrations/{registration}/checkout', [AdminRegistration::class, 'checkOut'])->name('seminars.registrations.checkout');
    Route::post('/seminars/{seminar}/registrations/{registration}/undo-checkin', [AdminRegistration::class, 'undoCheckIn'])->name('seminars.registrations.undo-checkin');
});
