<?php

namespace Tests\Feature\Admin;

use App\Mail\SeminarRegisteredMail;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\SeminarQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CheckInTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_check_in_and_undo_check_in_attendee(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user', 'name' => 'Lê Văn B']);
        $seminar = Seminar::create([
            'title' => 'Seminar Kiểm thử',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả A',
            'location' => 'Phòng 102',
            'description' => 'Nội dung',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        $registration = Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
            'status' => 'registered',
        ]);

        // Điểm danh tham dự
        $response = $this->actingAs($admin)->post(route('admin.seminars.registrations.checkin', [$seminar, $registration]));
        $response->assertSessionHas('ok');
        $this->assertNotNull($registration->fresh()->checked_in_at);
        $this->assertEquals('attended', $registration->fresh()->status);

        // Hoàn tác điểm danh
        $responseUndo = $this->actingAs($admin)->post(route('admin.seminars.registrations.undo-checkin', [$seminar, $registration]));
        $responseUndo->assertSessionHas('ok');
        $this->assertNull($registration->fresh()->checked_in_at);
        $this->assertEquals('registered', $registration->fresh()->status);
    }

    public function test_admin_can_quick_check_in_attendee_by_student_code(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'role' => 'user',
            'name' => 'Nguyễn Thị C',
            'student_code' => 'B20DCCN001',
            'email' => 'thic@test.com',
        ]);
        $seminar = Seminar::create([
            'title' => 'Seminar Big Data',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả Big Data',
            'location' => 'Hội trường 1',
            'description' => 'Nội dung',
            'starts_at' => now()->addDays(1),
            'ends_at' => now()->addDays(1)->addHours(2),
            'register_until' => now(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        $registration = Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
            'status' => 'registered',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.seminars.quick-checkin', $seminar), [
            'identifier' => 'B20DCCN001',
        ]);

        $response->assertSessionHas('ok');
        $this->assertNotNull($registration->fresh()->checked_in_at);
    }

    public function test_admin_can_manually_add_attendee(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $seminar = Seminar::create([
            'title' => 'Seminar DevOps',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả Cloud',
            'location' => 'Phòng 301',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 20,
            'status' => 'open',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.seminars.registrations.store', $seminar), [
            'name' => 'Trần Văn Khách',
            'email' => 'khach@test.com',
            'student_code' => 'K2026',
            'phone' => '0988776655',
            'check_in_now' => '1',
        ]);

        $response->assertSessionHas('ok');
        $user = User::where('email', 'khach@test.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('Trần Văn Khách', $user->name);

        $reg = Registration::where('seminar_id', $seminar->id)->where('user_id', $user->id)->first();
        $this->assertNotNull($reg);
        $this->assertNotNull($reg->checked_in_at);
    }

    public function test_admin_can_remove_attendee(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $seminar = Seminar::create([
            'title' => 'Seminar AI Robotics',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả R',
            'location' => 'Phòng 401',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 20,
            'status' => 'open',
        ]);

        $reg = Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.seminars.registrations.destroy', [$seminar, $reg]));
        $response->assertSessionHas('ok');
        $this->assertDatabaseMissing('registrations', ['id' => $reg->id]);
    }

    public function test_admin_can_export_attendees_csv(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user', 'name' => 'Sinh viên A', 'email' => 'sva@test.com']);
        $seminar = Seminar::create([
            'title' => 'Seminar Xuất Báo Cáo',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả E',
            'location' => 'Hội trường C',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.seminars.export', $seminar));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_view_print_sheet(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $seminar = Seminar::create([
            'title' => 'Seminar In Bảng Điểm Danh',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả P',
            'location' => 'Hội trường P',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.seminars.print', $seminar));
        $response->assertStatus(200);
        $response->assertSee('DANH SÁCH ĐIỂM DANH THAM DỰ SEMINAR');
    }

    public function test_admin_can_quick_check_in_by_qr_code_and_reject_wrong_seminar(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $seminar1 = Seminar::create([
            'title' => 'Seminar 1',
            'created_by' => $admin->id,
            'speaker' => 'A',
            'location' => 'P1',
            'description' => 'D',
            'starts_at' => now()->addDays(1),
            'ends_at' => now()->addDays(1)->addHours(2),
            'register_until' => now(),
            'capacity' => 10,
            'status' => 'open',
        ]);
        $seminar2 = Seminar::create([
            'title' => 'Seminar 2',
            'created_by' => $admin->id,
            'speaker' => 'B',
            'location' => 'P2',
            'description' => 'D',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 10,
            'status' => 'open',
        ]);

        $reg = Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar1->id,
        ]);

        // Mã QR của seminar khác (không hợp lệ)
        $this->actingAs($admin)
            ->post(route('admin.seminars.quick-checkin', $seminar2), [
                'identifier' => "SEMINAR:{$seminar1->id}:REG:{$reg->id}",
            ])
            ->assertSessionHas('err');
        $this->assertNull($reg->fresh()->checked_in_at);

        // Mã QR hợp lệ của đúng seminar hiện tại
        $this->actingAs($admin)
            ->post(route('admin.seminars.quick-checkin', $seminar1), [
                'identifier' => "SEMINAR:{$seminar1->id}:REG:{$reg->id}",
            ])
            ->assertSessionHas('ok');
        $this->assertNotNull($reg->fresh()->checked_in_at);
    }

    public function test_admin_manual_registration_respects_capacity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $seminar = Seminar::create([
            'title' => 'Seminar Giới Hạn 1 Chỗ',
            'created_by' => $admin->id,
            'speaker' => 'A',
            'location' => 'P1',
            'description' => 'D',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 1,
            'status' => 'open',
        ]);

        Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.seminars.registrations.store', $seminar), [
                'name' => 'Người Thứ 2',
                'email' => 'second@test.com',
            ])
            ->assertSessionHas('err');

        $this->assertEquals(1, $seminar->registrations()->count());
    }

    public function test_checkin_staff_role_can_check_in_but_cannot_modify_seminars(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $student = User::factory()->create(['role' => 'user', 'student_code' => 'SVSTAFF01']);

        $seminar = Seminar::create([
            'title' => 'Seminar Phân Quyền Nhân Viên Checkin',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả S',
            'location' => 'Phòng S',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(1),
            'ends_at' => now()->addDays(1)->addHours(2),
            'register_until' => now(),
            'capacity' => 30,
            'status' => 'open',
        ]);

        $reg = Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
        ]);

        // Nhân viên hỗ trợ (Staff) có thể xem danh sách, chi tiết và thực hiện điểm danh
        $this->actingAs($staff)->get(route('admin.seminars.index'))->assertStatus(200);
        $this->actingAs($staff)->get(route('admin.seminars.show', $seminar))->assertStatus(200);
        $this->actingAs($staff)->post(route('admin.seminars.quick-checkin', $seminar), [
            'identifier' => 'SVSTAFF01',
        ])->assertSessionHas('ok');
        $this->assertNotNull($reg->fresh()->checked_in_at);

        // Nhân viên hỗ trợ (Staff) KHÔNG thể tạo, sửa, xóa seminar hoặc quản lý tài khoản người dùng
        $this->actingAs($staff)->get(route('admin.seminars.create'))->assertStatus(403);
        $this->actingAs($staff)->get(route('admin.seminars.edit', $seminar))->assertStatus(403);
        $this->actingAs($staff)->delete(route('admin.seminars.destroy', $seminar))->assertStatus(403);
        $this->actingAs($staff)->get(route('admin.users.index'))->assertStatus(403);
    }

    public function test_admin_can_approve_all_pending_download_sample_csv_and_delete_questions(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $p1 = User::factory()->create(['email' => 'pending1@test.com']);
        $p2 = User::factory()->create(['email' => 'pending2@test.com']);
        $otherStudent = User::factory()->create(['role' => 'user']);

        $seminar = Seminar::create([
            'title' => 'Seminar Duyệt Nhanh Hàng Loạt',
            'created_by' => $admin->id,
            'speaker' => 'TS. Sơn',
            'location' => 'Phòng C1',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(6),
            'ends_at' => now()->addDays(6)->addHours(2),
            'register_until' => now()->addDays(5),
            'capacity' => 1,
            'requires_approval' => true,
            'status' => 'open',
        ]);

        $regP1 = Registration::create(['user_id' => $p1->id, 'seminar_id' => $seminar->id, 'status' => 'pending', 'created_at' => now()->subMinutes(10)]);
        $regP2 = Registration::create(['user_id' => $p2->id, 'seminar_id' => $seminar->id, 'status' => 'pending', 'created_at' => now()->subMinutes(5)]);

        $this->actingAs($admin)
            ->post(route('admin.seminars.registrations.approve-all', $seminar))
            ->assertSessionHas('ok');

        $this->assertSame('registered', $regP1->fresh()->status);
        $this->assertSame('waitlist', $regP2->fresh()->status);
        Mail::assertQueued(SeminarRegisteredMail::class, 2);

        // Tải tệp CSV mẫu
        $csvResponse = $this->actingAs($admin)->get(route('admin.seminars.sample-csv'));
        $csvResponse->assertOk();
        $this->assertStringContainsString('110124101@st.tvu.edu.vn', $csvResponse->streamedContent());

        // Kiểm tra phân quyền xóa câu hỏi Q&A
        $q = SeminarQuestion::create([
            'seminar_id' => $seminar->id,
            'user_id' => $p1->id,
            'question' => 'Câu hỏi nháp cần xóa?',
        ]);

        $this->actingAs($otherStudent)
            ->delete(route('seminars.questions.destroy', [$seminar, $q]))
            ->assertStatus(403);
        $this->assertModelExists($q);

        $this->actingAs($p1)
            ->delete(route('seminars.questions.destroy', [$seminar, $q]))
            ->assertSessionHas('ok');
        $this->assertModelMissing($q);
    }

    public function test_admin_seminar_show_paginates_registrations_when_exceeding_25(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $students = User::factory()->count(28)->create(['role' => 'user']);

        $seminar = Seminar::create([
            'title' => 'Seminar Phân Trang Danh Sách Tham Dự',
            'created_by' => $admin->id,
            'speaker' => 'TS. Minh',
            'location' => 'Hội trường A',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        foreach ($students as $student) {
            Registration::create([
                'user_id' => $student->id,
                'seminar_id' => $seminar->id,
                'status' => 'registered',
            ]);
        }

        $page1 = $this->actingAs($admin)->get(route('admin.seminars.show', $seminar));
        $page1->assertOk()
            ->assertSee('28 người')
            ->assertSee('class="pagination"', false)
            ->assertViewHas('regs', fn ($regs): bool => $regs->count() === 25 && $regs->total() === 28);

        $page2 = $this->actingAs($admin)->get(route('admin.seminars.show', [$seminar, 'page' => 2]));
        $page2->assertOk()
            ->assertViewHas('regs', fn ($regs): bool => $regs->count() === 3 && $regs->total() === 28);
    }

    public function test_undo_checkin_rejects_waitlist_pending_and_approve_rejects_attended(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $waitUser = User::factory()->create(['role' => 'user']);
        $pendingUser = User::factory()->create(['role' => 'user']);
        $attendedUser = User::factory()->create(['role' => 'user']);

        $seminar = Seminar::create([
            'title' => 'Seminar Kiểm Tra Trạng Thái Checkin',
            'created_by' => $admin->id,
            'speaker' => 'TS. Trạng Thái',
            'location' => 'Phòng B1',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 5,
            'status' => 'open',
        ]);

        $waitReg = Registration::create([
            'user_id' => $waitUser->id,
            'seminar_id' => $seminar->id,
            'status' => 'waitlist',
        ]);
        $pendingReg = Registration::create([
            'user_id' => $pendingUser->id,
            'seminar_id' => $seminar->id,
            'status' => 'pending',
        ]);
        $attendedReg = Registration::create([
            'user_id' => $attendedUser->id,
            'seminar_id' => $seminar->id,
            'status' => 'attended',
            'checked_in_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.seminars.registrations.undo-checkin', [$seminar, $waitReg]))
            ->assertSessionHas('err');
        $this->assertSame('waitlist', $waitReg->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.seminars.registrations.undo-checkin', [$seminar, $pendingReg]))
            ->assertSessionHas('err');
        $this->assertSame('pending', $pendingReg->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.seminars.registrations.approve', [$seminar, $attendedReg]))
            ->assertSessionHas('err');
        $this->assertSame('attended', $attendedReg->fresh()->status);
    }

    public function test_quick_checkin_rejects_ambiguous_duplicate_student_code(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student1 = User::factory()->create(['role' => 'user', 'student_code' => 'DUP110124']);
        $student2 = User::factory()->create(['role' => 'user', 'student_code' => 'DUP110124']);

        $seminar = Seminar::create([
            'title' => 'Seminar Trùng MSSV',
            'created_by' => $admin->id,
            'speaker' => 'TS. Trùng',
            'location' => 'Phòng B2',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 10,
            'status' => 'open',
        ]);

        $reg1 = Registration::create(['user_id' => $student1->id, 'seminar_id' => $seminar->id, 'status' => 'registered']);
        $reg2 = Registration::create(['user_id' => $student2->id, 'seminar_id' => $seminar->id, 'status' => 'registered']);

        $this->actingAs($admin)
            ->post(route('admin.seminars.quick-checkin', $seminar), ['identifier' => 'DUP110124'])
            ->assertSessionHas('err');

        $this->assertNull($reg1->fresh()->checked_in_at);
        $this->assertNull($reg2->fresh()->checked_in_at);
    }
}
