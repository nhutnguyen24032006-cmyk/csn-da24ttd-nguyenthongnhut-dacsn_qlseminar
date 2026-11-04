<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistration;
use App\Http\Controllers\Admin\SeminarController as AdminSeminar;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SeminarController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [SeminarController::class, 'index'])->name('home');
Route::get('/seminars/{seminar}', [SeminarController::class, 'show'])->name('seminars.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/seminars/{seminar}/register', [SeminarController::class, 'register'])->name('seminars.register');
    Route::delete('/seminars/{seminar}/register', [SeminarController::class, 'cancel'])->name('seminars.cancel');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class])->group(function () {
    // Seminar custom actions
    Route::patch('/seminars/{seminar}/toggle-status', [AdminSeminar::class, 'toggleStatus'])->name('seminars.toggle-status');
    Route::post('/seminars/{seminar}/duplicate', [AdminSeminar::class, 'duplicate'])->name('seminars.duplicate');
    Route::get('/seminars/{seminar}/export', [AdminSeminar::class, 'export'])->name('seminars.export');
    Route::get('/seminars/{seminar}/print', [AdminSeminar::class, 'print'])->name('seminars.print');
    Route::resource('seminars', AdminSeminar::class);

    // Attendee management & Check-in
    Route::post('/seminars/{seminar}/registrations', [AdminRegistration::class, 'store'])->name('seminars.registrations.store');
    Route::post('/seminars/{seminar}/quick-checkin', [AdminRegistration::class, 'quickCheckIn'])->name('seminars.quick-checkin');
    Route::post('/seminars/{seminar}/registrations/{registration}/checkin', [AdminRegistration::class, 'checkIn'])->name('seminars.registrations.checkin');
    Route::post('/seminars/{seminar}/registrations/{registration}/undo-checkin', [AdminRegistration::class, 'undoCheckIn'])->name('seminars.registrations.undo-checkin');
    Route::delete('/seminars/{seminar}/registrations/{registration}', [AdminRegistration::class, 'destroy'])->name('seminars.registrations.destroy');

    // Categories management
    Route::resource('categories', AdminCategory::class)->except(['create', 'show', 'edit']);
});
