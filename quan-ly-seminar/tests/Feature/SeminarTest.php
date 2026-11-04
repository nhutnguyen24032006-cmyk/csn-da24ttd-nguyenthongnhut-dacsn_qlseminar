<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeminarTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_seminars_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cat = Category::create(['name' => 'AI']);
        Seminar::create([
            'category_id' => $cat->id,
            'created_by' => $admin->id,
            'title' => 'Hội thảo AI 2026',
            'description' => 'Mô tả hội thảo',
            'speaker' => 'TS. Nhứt',
            'location' => 'Hội trường A',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Hội thảo AI 2026');
    }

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

        // Hủy đăng ký
        $response = $this->actingAs($student)->delete(route('seminars.cancel', $seminar));
        $response->assertSessionHas('ok');
        $this->assertDatabaseMissing('registrations', [
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
        ]);
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $student = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($student)->get('/admin/seminars');
        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_panel(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get('/admin/seminars');
        $response->assertStatus(200);
    }

    public function test_admin_can_filter_and_search_seminars(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cat1 = Category::create(['name' => 'Công nghệ phần mềm']);
        $cat2 = Category::create(['name' => 'Trí tuệ nhân tạo']);

        Seminar::create([
            'title' => 'Chuyên đề Clean Architecture',
            'category_id' => $cat1->id,
            'created_by' => $admin->id,
            'speaker' => 'ThS. Nguyễn Văn C',
            'location' => 'Phòng B102',
            'description' => 'Chi tiết...',
            'starts_at' => now()->addDays(5),
            'ends_at' => now()->addDays(5)->addHours(2),
            'register_until' => now()->addDays(4),
            'capacity' => 40,
            'status' => 'open',
        ]);

        Seminar::create([
            'title' => 'Chuyên đề Machine Learning',
            'category_id' => $cat2->id,
            'created_by' => $admin->id,
            'speaker' => 'TS. Trần D',
            'location' => 'Hội trường B',
            'description' => 'Chi tiết...',
            'starts_at' => now()->addDays(10),
            'ends_at' => now()->addDays(10)->addHours(2),
            'register_until' => now()->addDays(9),
            'capacity' => 60,
            'status' => 'cancelled',
        ]);

        // Search by keyword
        $response = $this->actingAs($admin)->get('/admin/seminars?q=Clean');
        $response->assertStatus(200);
        $response->assertSee('Chuyên đề Clean Architecture');
        $response->assertDontSee('Chuyên đề Machine Learning');

        // Filter by category
        $responseCat = $this->actingAs($admin)->get('/admin/seminars?category_id='.$cat2->id);
        $responseCat->assertStatus(200);
        $responseCat->assertSee('Chuyên đề Machine Learning');
        $responseCat->assertDontSee('Chuyên đề Clean Architecture');

        // Filter by status
        $responseStatus = $this->actingAs($admin)->get('/admin/seminars?status=cancelled');
        $responseStatus->assertStatus(200);
        $responseStatus->assertSee('Chuyên đề Machine Learning');
        $responseStatus->assertDontSee('Chuyên đề Clean Architecture');
    }

    public function test_admin_can_toggle_seminar_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $seminar = Seminar::create([
            'title' => 'Seminar bảo mật web',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả Test',
            'location' => 'Phòng 201',
            'description' => 'Nội dung',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 30,
            'status' => 'open',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.seminars.toggle-status', $seminar));
        $response->assertSessionHas('ok');
        $this->assertEquals('cancelled', $seminar->fresh()->status);

        $response2 = $this->actingAs($admin)->patch(route('admin.seminars.toggle-status', $seminar));
        $response2->assertSessionHas('ok');
        $this->assertEquals('open', $seminar->fresh()->status);
    }

    public function test_admin_can_duplicate_seminar(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $seminar = Seminar::create([
            'title' => 'Seminar gốc cần nhân bản',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả Gốc',
            'location' => 'Phòng 101',
            'description' => 'Mô tả gốc',
            'starts_at' => now()->addDays(1),
            'ends_at' => now()->addDays(1)->addHours(2),
            'register_until' => now(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.seminars.duplicate', $seminar));
        $response->assertSessionHas('ok');
        $this->assertDatabaseHas('seminars', [
            'title' => 'Seminar gốc cần nhân bản (Bản sao)',
            'speaker' => 'Diễn giả Gốc',
        ]);
    }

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

        // Check in
        $response = $this->actingAs($admin)->post(route('admin.seminars.registrations.checkin', [$seminar, $registration]));
        $response->assertSessionHas('ok');
        $this->assertNotNull($registration->fresh()->checked_in_at);
        $this->assertEquals('attended', $registration->fresh()->status);

        // Undo check in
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

    public function test_admin_can_manage_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Index
        $response = $this->actingAs($admin)->get(route('admin.categories.index'));
        $response->assertStatus(200);

        // Store
        $responseStore = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Điện toán lượng tử',
        ]);
        $responseStore->assertSessionHas('ok');
        $cat = Category::where('name', 'Điện toán lượng tử')->first();
        $this->assertNotNull($cat);

        // Update
        $responseUpdate = $this->actingAs($admin)->put(route('admin.categories.update', $cat), [
            'name' => 'Điện toán lượng tử & Ứng dụng',
        ]);
        $responseUpdate->assertSessionHas('ok');
        $this->assertEquals('Điện toán lượng tử & Ứng dụng', $cat->fresh()->name);

        // Destroy
        $responseDelete = $this->actingAs($admin)->delete(route('admin.categories.destroy', $cat));
        $responseDelete->assertSessionHas('ok');
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }
}
