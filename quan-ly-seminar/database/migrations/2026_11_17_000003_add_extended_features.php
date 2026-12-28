<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration bổ sung Điểm rèn luyện, giới hạn khóa/lớp, duyệt đăng ký, lịch trình, check-out và bảng Q&A.
 */
return new class extends Migration
{
    /** Thêm các cột mở rộng cho `seminars`, `registrations` và tạo bảng `seminar_questions`. */
    public function up(): void
    {
        Schema::table('seminars', function (Blueprint $table) {
            $table->unsignedSmallInteger('training_points')->default(3)->after('capacity');
            $table->string('target_cohort', 120)->nullable()->after('training_points');
            $table->boolean('requires_approval')->default(false)->after('target_cohort');
            $table->string('speaker_bio', 500)->nullable()->after('speaker');
            $table->text('agenda')->nullable()->after('description');
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->timestamp('checked_out_at')->nullable()->after('checked_in_at');
        });

        // Tạo bảng câu hỏi Hỏi đáp trực tiếp (Q&A) kèm lượt bình chọn và phản hồi
        Schema::create('seminar_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seminar_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('question');
            $table->text('answer')->nullable();
            $table->timestamp('answered_at')->nullable();
            $table->unsignedInteger('upvotes')->default(0);
            $table->timestamps();
        });
    }

    /** Xóa bảng `seminar_questions` và các cột mở rộng khi rollback. */
    public function down(): void
    {
        Schema::dropIfExists('seminar_questions');

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn('checked_out_at');
        });

        Schema::table('seminars', function (Blueprint $table) {
            $table->dropColumn(['training_points', 'target_cohort', 'requires_approval', 'speaker_bio', 'agenda']);
        });
    }
};
