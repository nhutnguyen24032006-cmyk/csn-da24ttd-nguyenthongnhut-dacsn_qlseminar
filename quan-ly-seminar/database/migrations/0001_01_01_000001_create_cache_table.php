<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration khởi tạo bảng lưu cache (`cache`) và khóa đồng bộ (`cache_locks`).
 */
return new class extends Migration
{
    /**
     * Tạo bảng `cache` và `cache_locks`.
     */
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();         // Khóa định danh dữ liệu cache
            $table->mediumText('value');              // Giá trị lưu trong cache
            $table->bigInteger('expiration')->index(); // Mốc timestamp hết hạn
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();         // Tên khóa nguyên tử
            $table->string('owner');                  // Chủ sở hữu khóa hiện tại
            $table->bigInteger('expiration')->index(); // Mốc hết hạn khóa
        });
    }

    /**
     * Xóa các bảng cache khi rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
