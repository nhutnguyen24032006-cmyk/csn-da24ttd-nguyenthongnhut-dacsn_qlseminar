<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration bổ sung upload banner/tài liệu, link họp trực tuyến và tạo 2 bảng `feedbacks`, `activity_logs`.
 */
return new class extends Migration
{
    /** Cập nhật bảng `seminars`, `users` và tạo bảng đánh giá + nhật ký hoạt động. */
    public function up(): void
    {
        Schema::table('seminars', function (Blueprint $table) {
            $table->string('banner_path')->nullable()->after('description');
            $table->string('attachment_path')->nullable()->after('banner_path');
            $table->string('attachment_name')->nullable()->after('attachment_path');
            $table->string('meeting_url')->nullable()->after('location');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('user')->change();
        });

        // Tạo bảng lưu đánh giá sao & góp ý (mỗi user chỉ có 1 đánh giá cho mỗi seminar)
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seminar_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamps();
            $table->unique(['seminar_id', 'user_id']);
        });

        // Tạo bảng lưu nhật ký thao tác của Ban tổ chức
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 60);
            $table->string('description');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    /** Xóa bảng `activity_logs`, `feedbacks` và các cột mở rộng khi rollback. */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('feedbacks');

        Schema::table('seminars', function (Blueprint $table) {
            $table->dropColumn(['banner_path', 'attachment_path', 'attachment_name', 'meeting_url']);
        });
    }
};
