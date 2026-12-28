<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration khởi tạo các bảng nền tảng của Laravel: `users`, `password_reset_tokens` và `sessions`.
 */
return new class extends Migration
{
    /**
     * Tạo mới các bảng tài khoản, token khôi phục mật khẩu và phiên đăng nhập.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                 // Họ tên người dùng
            $table->string('email')->unique();                      // Email đăng nhập (duy nhất)
            $table->timestamp('email_verified_at')->nullable();     // Thời điểm xác thực email
            $table->string('password');                             // Mật khẩu đã mã hóa Bcrypt
            $table->rememberToken();                                // Token ghi nhớ đăng nhập
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();                     // Email yêu cầu đặt lại mật khẩu
            $table->string('token');                                // Mã token khôi phục
            $table->timestamp('created_at')->nullable();            // Thời điểm phát sinh token
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();                        // Mã định danh phiên làm việc
            $table->foreignId('user_id')->nullable()->index();      // ID người dùng gắn với phiên
            $table->string('ip_address', 45)->nullable();           // Địa chỉ IP
            $table->text('user_agent')->nullable();                 // Thông tin trình duyệt
            $table->longText('payload');                            // Dữ liệu phiên tuần tự hóa
            $table->integer('last_activity')->index();              // Mốc thời gian tương tác gần nhất
        });
    }

    /**
     * Xóa các bảng khi rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
