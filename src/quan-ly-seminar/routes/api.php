<?php

use App\Http\Controllers\Api\SeminarApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Nhóm Route Public REST API (v1 - JSON)
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1')->middleware('throttle:60,1')->name('api.')->group(function () {
    Route::get('/seminars', [SeminarApiController::class, 'index'])->name('seminars.index'); // Lấy danh sách seminar công khai dạng JSON
    Route::get('/seminars/{seminar}', [SeminarApiController::class, 'show'])->name('seminars.show'); // Lấy chi tiết 1 seminar dạng JSON
});
