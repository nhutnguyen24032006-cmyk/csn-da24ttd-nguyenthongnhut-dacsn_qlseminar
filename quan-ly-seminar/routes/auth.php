<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Nhóm Route Xác thực & Tài khoản cá nhân (Auth + Profile)
|--------------------------------------------------------------------------
*/

// Các trang chỉ cho khách chưa đăng nhập truy cập (guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');                   // Hiển thị form đăng nhập
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:15,1');        // Xử lý đăng nhập (giới hạn 15 lần/phút)
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');         // Hiển thị form tạo tài khoản
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');  // Xử lý đăng ký tài khoản mới
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request'); // Form quên mật khẩu
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:10,1')->name('password.email');       // Gửi link đặt lại qua email
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset'); // Form đặt mật khẩu mới
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.store');       // Lưu mật khẩu mới
});

// Các thao tác tài khoản yêu cầu đã đăng nhập (auth)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');                  // Đăng xuất khỏi hệ thống
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');       // Trang cài đặt hồ sơ cá nhân
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');   // Cập nhật họ tên, MSSV, SĐT
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password'); // Đổi mật khẩu tài khoản
});
