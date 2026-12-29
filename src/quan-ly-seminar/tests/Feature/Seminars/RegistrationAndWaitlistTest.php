<?php

namespace Tests\Feature\Seminars;

use App\Mail\SeminarBulkMail;
use App\Mail\SeminarRegisteredMail;
use App\Mail\SeminarReminderMail;
use App\Mail\WaitlistPromotedMail;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\SeminarQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationAndWaitlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_and_cancel_seminar(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $seminar = Seminar::create([
            'created_by' => $admin->id,
            'title' => 'Workshop Laravel',
            'description' => 'Mô tả',
            'speaker' => 'Diễn giả B',
            'location' => 'Phòng Lab',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(2),
            'register_until' => now()->addDays(2),
            'capacity' => 30,
            'status' => 'open',
        ]);

        // Đăng ký
        $response = $this->actingAs($student)->post(route('seminars.register', $seminar));
        $response->assertSessionHas('ok');
        $this->assertDatabaseHas('registrations', [
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
        ]);

        // Trang chủ hiển thị dải chào mừng và huy hiệu Đã đăng ký trên thẻ
        $this->actingAs($student)
            ->get('/')
            ->assertOk()
            ->assertSee('Vé của tôi:')
            ->assertSee('Bạn đã đăng ký');

        // Hủy đăng ký
        $response = $this->actingAs($student)->delete(route('seminars.cancel', $seminar));
        $response->assertSessionHas('ok');
        $this->assertDatabaseMissing('registrations', [
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
        ]);

        // Gửi yêu cầu hủy khi chưa đăng ký phải trả về thông báo lỗi thay vì báo thành công
        $this->actingAs($student)
            ->delete(route('seminars.cancel', $seminar))
            ->assertRedirect()
            ->assertSessionHas('err', 'Bạn chưa đăng ký seminar này.')
            ->assertSessionMissing('ok');
    }

    public function test_student_can_view_my_seminars_and_update_profile(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $seminar = Seminar::create([
            'title' => 'Seminar Vé QR',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả QR',
            'location' => 'Hội trường E',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(2),
            'register_until' => now()->addDays(2),
            'capacity' => 50,
            'status' => 'open',
        ]);

        $reg = Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
        ]);

        $this->actingAs($student)
            ->get(route('seminars.my'))
            ->assertStatus(200)
            ->assertSee('Seminar Vé QR')
            ->assertSee("SEMINAR:{$seminar->id}:REG:{$reg->id}");

        $this->actingAs($student)
            ->put(route('profile.update'), [
                'name' => 'Sinh Viên Cập Nhật',
                'student_code' => '110124999',
                'phone' => '0911223344',
            ])
            ->assertSessionHas('ok');

        $this->assertEquals('Sinh Viên Cập Nhật', $student->fresh()->name);
        $this->assertEquals('110124999', $student->fresh()->student_code);
    }

    public function test_checked_in_attendee_cannot_cancel_registration(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $seminar = Seminar::create([
            'title' => 'Seminar Đã Điểm Danh Sớm',
            'created_by' => $admin->id,
            'speaker' => 'A',
            'location' => 'P1',
            'description' => 'D',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 10,
            'status' => 'open',
        ]);
        $registration = Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
            'checked_in_at' => now(),
        ]);

        $response = $this->actingAs($student)
            ->delete(route('seminars.cancel', $seminar));

        $response->assertRedirect();
        $response->assertSessionHas('err', 'Bạn đã điểm danh tham dự, không thể hủy đăng ký.');
        $this->assertModelExists($registration);
    }

    public function test_registration_sends_confirmation_email_and_scheduler_sends_24h_reminder(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user', 'email' => 'student_mail@test.com']);
        $seminar = Seminar::create([
            'title' => 'Seminar Gửi Email',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả Email',
            'location' => 'Phòng E1',
            'description' => 'Mô tả',
            'starts_at' => now()->addHours(12),
            'ends_at' => now()->addHours(14),
            'register_until' => now()->addHours(10),
            'capacity' => 20,
            'status' => 'open',
        ]);

        $this->actingAs($student)
            ->post(route('seminars.register', $seminar))
            ->assertSessionHas('ok');

        Mail::assertQueued(SeminarRegisteredMail::class, function ($mail) use ($student) {
            return $mail->hasTo($student->email);
        });

        $this->artisan('seminars:send-reminders')->assertExitCode(0);

        Mail::assertQueued(SeminarReminderMail::class, function ($mail) use ($student) {
            return $mail->hasTo($student->email);
        });

        $this->assertNotNull(Registration::first()->reminder_sent_at);

        // Chạy lại lệnh một lần nữa sẽ không gửi trùng email nhắc nhở
        Mail::fake();
        $this->artisan('seminars:send-reminders')->assertExitCode(0);
        Mail::assertNothingQueued();
    }

    public function test_waitlist_registration_and_automatic_promotion_when_seat_opens(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $student1 = User::factory()->create(['role' => 'user', 'email' => 's1@test.com']);
        $student2 = User::factory()->create(['role' => 'user', 'email' => 's2@test.com']);

        $seminar = Seminar::create([
            'title' => 'Seminar 1 Chỗ Duy Nhất',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả W',
            'location' => 'Phòng W',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 1,
            'status' => 'open',
        ]);

        // Sinh viên 1 nhận được suất tham dự chính thức
        $this->actingAs($student1)->post(route('seminars.register', $seminar));
        $this->assertDatabaseHas('registrations', [
            'user_id' => $student1->id,
            'seminar_id' => $seminar->id,
            'status' => 'registered',
        ]);

        // Sinh viên 2 được đưa vào danh sách chờ (waitlist)
        $this->actingAs($student2)->post(route('seminars.register', $seminar));
        $this->assertDatabaseHas('registrations', [
            'user_id' => $student2->id,
            'seminar_id' => $seminar->id,
            'status' => 'waitlist',
        ]);

        // Sinh viên 1 hủy đăng ký -> Sinh viên 2 tự động được đôn lên suất chính thức
        $this->actingAs($student1)->delete(route('seminars.cancel', $seminar));

        $this->assertDatabaseMissing('registrations', ['user_id' => $student1->id]);
        $this->assertDatabaseHas('registrations', [
            'user_id' => $student2->id,
            'seminar_id' => $seminar->id,
            'status' => 'registered',
        ]);

        Mail::assertQueued(WaitlistPromotedMail::class, function ($mail) use ($student2) {
            return $mail->hasTo($student2->email);
        });
    }

    public function test_user_can_request_password_reset_and_reset_password(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'forgot@test.com',
        ]);

        $this->get(route('password.request'))->assertStatus(200);

        $this->post(route('password.email'), ['email' => 'forgot@test.com'])
            ->assertSessionHas('ok');

        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => 'forgot@test.com']))
            ->assertStatus(200);

        $this->post(route('password.store'), [
            'token' => $token,
            'email' => 'forgot@test.com',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }

    public function test_pending_registrations_excluded_from_official_bulk_email_and_waitlist_promotion(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $officialUser = User::factory()->create(['role' => 'user', 'email' => 'official@test.com']);
        $pendingUser = User::factory()->create(['role' => 'user', 'email' => 'pending@test.com']);
        $waitlistUser = User::factory()->create(['role' => 'user', 'email' => 'waitlist@test.com']);

        $seminar = Seminar::create([
            'title' => 'Seminar Kiểm Tra Pending',
            'created_by' => $admin->id,
            'speaker' => 'TS. Duyệt',
            'location' => 'Hội trường B',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(2),
            'register_until' => now()->addDays(2),
            'capacity' => 2,
            'requires_approval' => true,
            'status' => 'open',
        ]);

        Registration::create([
            'user_id' => $officialUser->id,
            'seminar_id' => $seminar->id,
            'status' => 'registered',
        ]);
        $pendingReg = Registration::create([
            'user_id' => $pendingUser->id,
            'seminar_id' => $seminar->id,
            'status' => 'pending',
        ]);
        $waitlistReg = Registration::create([
            'user_id' => $waitlistUser->id,
            'seminar_id' => $seminar->id,
            'status' => 'waitlist',
        ]);

        $this->actingAs($admin)->post(route('admin.seminars.bulk-email', $seminar), [
            'recipient_group' => 'official',
            'subject' => 'Thông báo chính thức',
            'message' => 'Chỉ gửi cho người đã được duyệt.',
        ])->assertSessionHas('ok');

        Mail::assertQueued(SeminarBulkMail::class, 1);
        Mail::assertQueued(SeminarBulkMail::class, fn (SeminarBulkMail $mail): bool => $mail->hasTo('official@test.com'));

        $this->actingAs($admin)
            ->delete(route('admin.seminars.registrations.destroy', [$seminar, $pendingReg]))
            ->assertSessionHas('ok');

        $this->assertSame('waitlist', $waitlistReg->fresh()->status);
        Mail::assertNotQueued(WaitlistPromotedMail::class);
    }

    public function test_locked_authenticated_user_is_logged_out_and_question_upvote_is_once_per_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);

        $seminar = Seminar::create([
            'title' => 'Seminar Bảo Mật Phiên & Q&A',
            'created_by' => $admin->id,
            'speaker' => 'TS. Bảo Mật',
            'location' => 'Phòng B2',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(2),
            'register_until' => now()->addDays(2),
            'capacity' => 30,
            'status' => 'open',
        ]);

        $question = SeminarQuestion::create([
            'seminar_id' => $seminar->id,
            'user_id' => $student->id,
            'question' => 'Câu hỏi kiểm tra giới hạn bình chọn?',
        ]);

        $this->actingAs($student)
            ->post(route('seminars.questions.upvote', [$seminar, $question]))
            ->assertSessionHas('ok');
        $this->assertSame(1, $question->fresh()->upvotes);

        $this->actingAs($student)
            ->post(route('seminars.questions.upvote', [$seminar, $question]))
            ->assertSessionHas('err');
        $this->assertSame(1, $question->fresh()->upvotes);

        // Xóa sạch cache để xác minh lượt bình chọn vẫn được giữ bền vững trong CSDL
        Cache::flush();
        $this->actingAs($student)
            ->post(route('seminars.questions.upvote', [$seminar, $question]))
            ->assertSessionHas('err');
        $this->assertSame(1, $question->fresh()->upvotes);
        $this->assertDatabaseHas('seminar_question_upvotes', [
            'seminar_question_id' => $question->id,
            'user_id' => $student->id,
        ]);

        $student->update(['is_active' => false]);

        $lockedResponse = $this->actingAs($student->fresh())->get(route('seminars.my'));
        $lockedResponse->assertRedirect(route('login'));
        $lockedResponse->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_increasing_seminar_capacity_automatically_promotes_waitlist_and_supports_attachment_removal(): void
    {
        Mail::fake();
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $s1 = User::factory()->create(['email' => 'seat1@test.com']);
        $w1 = User::factory()->create(['email' => 'wait1@test.com']);
        $w2 = User::factory()->create(['email' => 'wait2@test.com']);

        Storage::disk('public')->put('seminars/attachments/remove-me.pdf', 'pdf-bytes');

        $seminar = Seminar::create([
            'title' => 'Seminar Tăng Sức Chứa Hội Trường',
            'created_by' => $admin->id,
            'speaker' => 'PGS.TS. Bình',
            'location' => 'Hội trường D',
            'description' => 'Mô tả',
            'attachment_path' => 'seminars/attachments/remove-me.pdf',
            'attachment_name' => 'remove-me.pdf',
            'starts_at' => now()->addDays(5)->setTime(14, 0),
            'ends_at' => now()->addDays(5)->setTime(16, 0),
            'register_until' => now()->addDays(4)->setTime(23, 59),
            'capacity' => 1,
            'status' => 'open',
        ]);

        Registration::create(['user_id' => $s1->id, 'seminar_id' => $seminar->id, 'status' => 'registered']);
        $regW1 = Registration::create(['user_id' => $w1->id, 'seminar_id' => $seminar->id, 'status' => 'waitlist', 'created_at' => now()->subMinutes(10)]);
        $regW2 = Registration::create(['user_id' => $w2->id, 'seminar_id' => $seminar->id, 'status' => 'waitlist', 'created_at' => now()->subMinutes(5)]);

        $this->actingAs($admin)
            ->put(route('admin.seminars.update', $seminar), [
                'title' => $seminar->title,
                'speaker' => $seminar->speaker,
                'location' => 'Hội trường Lớn Khu A',
                'description' => $seminar->description,
                'starts_at' => $seminar->starts_at->format('Y-m-d\TH:i'),
                'ends_at' => $seminar->ends_at->format('Y-m-d\TH:i'),
                'register_until' => $seminar->register_until->format('Y-m-d\TH:i'),
                'capacity' => 2,
                'status' => 'open',
                'remove_attachment' => '1',
            ])
            ->assertRedirect(route('admin.seminars.show', $seminar))
            ->assertSessionHas('ok');

        $this->assertSame('registered', $regW1->fresh()->status);
        $this->assertSame('waitlist', $regW2->fresh()->status);
        $this->assertNull($seminar->fresh()->attachment_path);
        $this->assertNull($seminar->fresh()->attachment_name);
        Storage::disk('public')->assertMissing('seminars/attachments/remove-me.pdf');

        Mail::assertQueued(WaitlistPromotedMail::class, fn ($mail) => $mail->hasTo('wait1@test.com'));
        Mail::assertNotQueued(WaitlistPromotedMail::class, fn ($mail) => $mail->hasTo('wait2@test.com'));
    }

    public function test_reminder_command_skips_inactive_users(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $activeStudent = User::factory()->create(['role' => 'user', 'email' => 'active_rem@test.com', 'is_active' => true]);
        $lockedStudent = User::factory()->create(['role' => 'user', 'email' => 'locked_rem@test.com', 'is_active' => false]);

        $seminar = Seminar::create([
            'title' => 'Seminar Nhắc Lịch Lọc Khóa',
            'created_by' => $admin->id,
            'speaker' => 'TS. Remind',
            'location' => 'Phòng R1',
            'description' => 'Mô tả',
            'starts_at' => now()->addHours(10),
            'ends_at' => now()->addHours(12),
            'register_until' => now()->addHours(8),
            'capacity' => 20,
            'status' => 'open',
        ]);

        Registration::create(['user_id' => $activeStudent->id, 'seminar_id' => $seminar->id, 'status' => 'registered']);
        Registration::create(['user_id' => $lockedStudent->id, 'seminar_id' => $seminar->id, 'status' => 'registered']);

        $this->artisan('seminars:send-reminders')->assertExitCode(0);

        Mail::assertQueued(SeminarReminderMail::class, 1);
        Mail::assertQueued(SeminarReminderMail::class, fn (SeminarReminderMail $mail) => $mail->hasTo('active_rem@test.com'));
        Mail::assertNotQueued(SeminarReminderMail::class, fn (SeminarReminderMail $mail) => $mail->hasTo('locked_rem@test.com'));
    }
}
