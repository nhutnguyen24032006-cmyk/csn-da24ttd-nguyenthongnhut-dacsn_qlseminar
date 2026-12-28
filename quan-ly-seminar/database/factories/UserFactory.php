<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Factory sinh dữ liệu giả lập cho model `User` phục vụ kiểm thử tự động PHPUnit.
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /** Mật khẩu băm dùng chung trong các lần tạo user giả để tăng tốc chạy test. */
    protected static ?string $password;

    /**
     * Khai báo trạng thái mặc định cho một bản ghi User giả lập.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),                                     // Họ tên ngẫu nhiên
            'email' => fake()->unique()->safeEmail(),                     // Email duy nhất hợp lệ
            'email_verified_at' => now(),                                 // Đánh dấu đã xác thực email
            'password' => static::$password ??= Hash::make('password'),   // Mật khẩu mặc định "password"
            'remember_token' => Str::random(10),                          // Token ghi nhớ đăng nhập
            'is_active' => true,                                          // Trạng thái tài khoản đang hoạt động
        ];
    }

    /**
     * Trạng thái tài khoản chưa xác thực địa chỉ email.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
