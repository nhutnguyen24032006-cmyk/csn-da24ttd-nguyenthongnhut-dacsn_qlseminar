<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bổ sung chỉ mục (index) cho các cột thường xuyên lọc/sắp xếp
 * và tạo bảng `seminar_question_upvotes` lưu lượt bình chọn Q&A bền vững trong CSDL.
 */
return new class extends Migration
{
    /**
     * Tạo các index tối ưu truy vấn và bảng lưu lượt bình chọn câu hỏi.
     */
    public function up(): void
    {
        // Index cho bảng seminars (lọc theo trạng thái công bố, ngày bắt đầu, kết thúc và hạn đăng ký)
        Schema::table('seminars', function (Blueprint $table) {
            $table->index(['status', 'starts_at']);
            $table->index('ends_at');
            $table->index('register_until');
        });

        // Index cho bảng registrations (đếm suất chính thức/hàng chờ, check-in, nhắc lịch 24h)
        Schema::table('registrations', function (Blueprint $table) {
            $table->index(['seminar_id', 'status']);
            $table->index('checked_in_at');
            $table->index(['status', 'reminder_sent_at']);
        });

        // Index cho bảng users (lọc vai trò/khóa tài khoản, quét nhanh MSSV)
        Schema::table('users', function (Blueprint $table) {
            $table->index(['role', 'is_active']);
            $table->index('student_code');
        });

        // Index cho bảng activity_logs (sắp xếp mới nhất & tìm kiếm mã hành động)
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index('created_at');
            $table->index('action');
        });

        // Bảng trung gian lưu lượt upvote Q&A bền vững thay thế Cache tạm thời
        Schema::create('seminar_question_upvotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seminar_question_id')->constrained('seminar_questions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // Ràng buộc duy nhất để mỗi người dùng chỉ bình chọn 1 lần cho mỗi câu hỏi
            $table->unique(['seminar_question_id', 'user_id']);
        });
    }

    /**
     * Xóa bảng upvote và gỡ các index đã thêm khi rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminar_question_upvotes');

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['action']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'is_active']);
            $table->dropIndex(['student_code']);
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropIndex(['seminar_id', 'status']);
            $table->dropIndex(['checked_in_at']);
            $table->dropIndex(['status', 'reminder_sent_at']);
        });

        Schema::table('seminars', function (Blueprint $table) {
            $table->dropIndex(['status', 'starts_at']);
            $table->dropIndex(['ends_at']);
            $table->dropIndex(['register_until']);
        });
    }
};
