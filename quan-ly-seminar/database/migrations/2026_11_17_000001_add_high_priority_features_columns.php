<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration bổ sung cờ khóa tài khoản (`is_active`) và mốc gửi nhắc lịch 24h (`reminder_sent_at`).
 */
return new class extends Migration
{
    /** Thêm cột `is_active` và `reminder_sent_at`. */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('phone');
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->timestamp('reminder_sent_at')->nullable()->after('checked_in_at');
        });
    }

    /** Gỡ bỏ các cột vừa bổ sung khi rollback. */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn('reminder_sent_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
