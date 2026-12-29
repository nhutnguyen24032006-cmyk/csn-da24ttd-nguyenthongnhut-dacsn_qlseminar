<?php

namespace Tests\Feature\Admin;

use App\Mail\SeminarBulkMail;
use App\Models\Category;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeminarManagementTest extends TestCase
{
    use RefreshDatabase;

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

        // Tìm kiếm theo từ khóa
        $response = $this->actingAs($admin)->get('/admin/seminars?q=Clean');
        $response->assertStatus(200);
        $response->assertSee('Chuyên đề Clean Architecture');
        $response->assertDontSee('Chuyên đề Machine Learning');

        // Lọc theo chủ đề chuyên môn
        $responseCat = $this->actingAs($admin)->get('/admin/seminars?category_id='.$cat2->id);
        $responseCat->assertStatus(200);
        $responseCat->assertSee('Chuyên đề Machine Learning');
        $responseCat->assertDontSee('Chuyên đề Clean Architecture');

        // Lọc theo trạng thái seminar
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

    public function test_admin_can_manage_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Trang danh sách chủ đề
        $response = $this->actingAs($admin)->get(route('admin.categories.index'));
        $response->assertStatus(200);

        // Tạo mới chủ đề
        $responseStore = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Điện toán lượng tử',
        ]);
        $responseStore->assertSessionHas('ok');
        $cat = Category::where('name', 'Điện toán lượng tử')->first();
        $this->assertNotNull($cat);

        // Cập nhật tên chủ đề
        $responseUpdate = $this->actingAs($admin)->put(route('admin.categories.update', $cat), [
            'name' => 'Điện toán lượng tử & Ứng dụng',
        ]);
        $responseUpdate->assertSessionHas('ok');
        $this->assertEquals('Điện toán lượng tử & Ứng dụng', $cat->fresh()->name);

        // Xóa chủ đề
        $responseDelete = $this->actingAs($admin)->delete(route('admin.categories.destroy', $cat));
        $responseDelete->assertSessionHas('ok');
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }

    public function test_admin_can_manage_users_roles_and_lock_accounts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'role' => 'user',
            'name' => 'Sinh Viên Bị Khóa',
            'email' => 'locked@test.com',
            'password' => bcrypt('123456'),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertStatus(200)
            ->assertSee('Sinh Viên Bị Khóa');

        // Chuyển đổi vai trò sang admin và trả về ban đầu
        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-role', $student))
            ->assertSessionHas('ok');
        $this->assertEquals('admin', $student->fresh()->role);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-role', $student))
            ->assertSessionHas('ok');
        $this->assertEquals('user', $student->fresh()->role);

        // Khóa tài khoản người dùng
        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-status', $student))
            ->assertSessionHas('ok');
        $this->assertFalse($student->fresh()->is_active);

        // Người dùng bị khóa không thể đăng nhập
        auth()->logout();
        $this->post('/login', [
            'email' => 'locked@test.com',
            'password' => '123456',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_import_csv_send_bulk_email_and_view_dashboard_and_logs(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $seminar = Seminar::create([
            'title' => 'Seminar Import & Bulk Mail',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả Import',
            'location' => 'Phòng I1',
            'meeting_url' => 'https://meet.google.com/abc-defg-hij',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        $csvContent = "Họ và tên,Email,MSSV,SĐT\nTrần Nhập Khẩu 1,imp1@test.com,110124101,0901112222\nLê Nhập Khẩu 2,imp2@test.com,110124102,0903334444\n";
        $file = UploadedFile::fake()->createWithContent('attendees.csv', $csvContent);

        $this->actingAs($admin)
            ->post(route('admin.seminars.registrations.import', $seminar), [
                'csv_file' => $file,
                'check_in_imported' => '1',
            ])
            ->assertSessionHas('ok');

        $this->assertEquals(2, $seminar->registrations()->count());
        $this->assertEquals(2, $seminar->checkedInCount());

        // Gửi email hàng loạt cho người tham dự
        $this->actingAs($admin)
            ->post(route('admin.seminars.bulk-email', $seminar), [
                'recipient_group' => 'checked_in',
                'subject' => 'Tài liệu sau buổi hội thảo',
                'message' => 'Cảm ơn các bạn đã tham dự đầy đủ.',
            ])
            ->assertSessionHas('ok');

        Mail::assertQueued(SeminarBulkMail::class, 2);

        // Bảng thống kê Dashboard & nhật ký hoạt động hệ thống
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.logs.index'))
            ->assertStatus(200)
            ->assertSee('registration.import')
            ->assertSee('seminar.bulk_email');
    }

    public function test_admin_dashboard_date_filter_and_summary_csv_exports(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $student = User::factory()->create([
            'role' => 'user',
            'name' => 'Sinh Viên Tích Cực',
            'student_code' => '110124142',
        ]);
        $category = Category::create(['name' => 'Khoa học dữ liệu']);

        $oldSeminar = Seminar::create([
            'title' => 'Seminar Tháng Cũ Ngoài Bộ Lọc',
            'category_id' => $category->id,
            'created_by' => $admin->id,
            'speaker' => 'TS. A',
            'location' => 'P1',
            'description' => 'Mô tả cũ',
            'starts_at' => now()->subMonths(4)->startOfMonth()->addDays(5),
            'ends_at' => now()->subMonths(4)->startOfMonth()->addDays(5)->addHours(2),
            'register_until' => now()->subMonths(4)->startOfMonth()->addDays(4),
            'capacity' => 50,
            'training_points' => 3,
            'status' => 'open',
        ]);

        $recentSeminar = Seminar::create([
            'title' => 'Seminar Trong Khoảng Lọc',
            'category_id' => $category->id,
            'created_by' => $admin->id,
            'speaker' => 'TS. B',
            'location' => 'Hội trường C7',
            'description' => 'Mô tả mới',
            'starts_at' => now()->subDays(2),
            'ends_at' => now()->subDays(2)->addHours(2),
            'register_until' => now()->subDays(3),
            'capacity' => 60,
            'training_points' => 5,
            'status' => 'open',
        ]);

        Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $oldSeminar->id,
            'status' => 'attended',
            'checked_in_at' => $oldSeminar->starts_at,
        ]);

        Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $recentSeminar->id,
            'status' => 'attended',
            'checked_in_at' => $recentSeminar->starts_at,
        ]);

        $from = now()->subDays(10)->format('Y-m-d');
        $to = now()->addDays(2)->format('Y-m-d');

        // Thống kê Dashboard khi lọc theo khoảng thời gian gần đây
        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['from' => $from, 'to' => $to]))
            ->assertOk()
            ->assertSee('Seminar Trong Khoảng Lọc')
            ->assertDontSee('Seminar Tháng Cũ Ngoài Bộ Lọc')
            ->assertSee('Sinh Viên Tích Cực')
            ->assertSee('+5 điểm');

        // Xuất tệp CSV tổng hợp theo seminar
        $seminarsCsvResponse = $this->actingAs($admin)
            ->get(route('admin.dashboard.export-seminars', ['from' => $from, 'to' => $to]));
        $seminarsCsvResponse->assertOk();
        $seminarsCsvContent = $seminarsCsvResponse->streamedContent();
        $this->assertStringContainsString('Seminar Trong Khoảng Lọc', $seminarsCsvContent);
        $this->assertStringNotContainsString('Seminar Tháng Cũ Ngoài Bộ Lọc', $seminarsCsvContent);

        // Xuất tệp CSV tổng hợp sinh viên & điểm rèn luyện
        $studentsCsvResponse = $this->actingAs($admin)
            ->get(route('admin.dashboard.export-students', ['from' => $from, 'to' => $to]));
        $studentsCsvResponse->assertOk();
        $studentsCsvContent = $studentsCsvResponse->streamedContent();
        $this->assertStringContainsString('Sinh Viên Tích Cực', $studentsCsvContent);
        $this->assertStringContainsString('110124142', $studentsCsvContent);
        $this->assertStringContainsString('Seminar Trong Khoảng Lọc', $studentsCsvContent);
        $this->assertStringNotContainsString('Seminar Tháng Cũ Ngoài Bộ Lọc', $studentsCsvContent);

        // Người dùng không phải admin không được phép truy cập xuất báo cáo CSV tổng hợp
        $this->actingAs($student)
            ->get(route('admin.dashboard.export-seminars'))
            ->assertForbidden();
        $this->actingAs($staff)
            ->get(route('admin.dashboard.export-students'))
            ->assertForbidden();
    }

    public function test_admin_can_edit_full_seminar_with_waitlist_without_increasing_capacity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $officialStudent = User::factory()->create(['role' => 'user']);
        $waitlistedStudent = User::factory()->create(['role' => 'user']);
        $pendingStudent = User::factory()->create(['role' => 'user']);

        $seminar = Seminar::create([
            'title' => 'Seminar Sức Chứa Khớp Chính Thức',
            'created_by' => $admin->id,
            'speaker' => 'TS. Kiểm Chứng',
            'location' => 'Phòng Lab 1',
            'description' => 'Mô tả ban đầu',
            'starts_at' => now()->addDays(4),
            'ends_at' => now()->addDays(4)->addHours(2),
            'register_until' => now()->addDays(3),
            'capacity' => 1,
            'status' => 'open',
        ]);

        Registration::create([
            'user_id' => $officialStudent->id,
            'seminar_id' => $seminar->id,
            'status' => 'registered',
        ]);
        Registration::create([
            'user_id' => $waitlistedStudent->id,
            'seminar_id' => $seminar->id,
            'status' => 'waitlist',
        ]);
        Registration::create([
            'user_id' => $pendingStudent->id,
            'seminar_id' => $seminar->id,
            'status' => 'pending',
        ]);

        $editResponse = $this->actingAs($admin)->get(route('admin.seminars.edit', $seminar));
        $editResponse->assertOk();
        $editResponse->assertSee('min="1"', false);

        $updateResponse = $this->actingAs($admin)->put(route('admin.seminars.update', $seminar), [
            'title' => 'Seminar Đã Cập Nhật Địa Điểm',
            'speaker' => 'TS. Kiểm Chứng',
            'location' => 'Phòng Lab 2',
            'description' => 'Mô tả cập nhật',
            'starts_at' => now()->addDays(4)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(4)->addHours(2)->format('Y-m-d\TH:i'),
            'register_until' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'capacity' => 1,
            'status' => 'open',
        ]);

        $updateResponse->assertRedirect(route('admin.seminars.show', $seminar));
        $this->assertSame('Phòng Lab 2', $seminar->fresh()->location);
        $this->assertSame(1, $seminar->fresh()->capacity);
    }

    public function test_duplicate_seminar_creates_draft_and_isolates_uploaded_files(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        Storage::disk('public')->put('seminars/attachments/original-slide.pdf', 'original-pdf-content');

        $original = Seminar::create([
            'title' => 'Seminar Có File Đính Kèm',
            'created_by' => $admin->id,
            'speaker' => 'TS. File',
            'location' => 'Phòng A1',
            'description' => 'Mô tả gốc',
            'attachment_path' => 'seminars/attachments/original-slide.pdf',
            'attachment_name' => 'slide.pdf',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 40,
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.seminars.duplicate', $original))
            ->assertSessionHas('ok');

        $cloned = Seminar::where('id', '!=', $original->id)->firstOrFail();

        $this->assertSame('draft', $cloned->status);
        $this->assertNotNull($cloned->attachment_path);
        $this->assertNotSame($original->attachment_path, $cloned->attachment_path);
        Storage::disk('public')->assertExists($cloned->attachment_path);

        $clonedPath = $cloned->attachment_path;
        $this->actingAs($admin)->delete(route('admin.seminars.destroy', $cloned))->assertSessionHas('ok');

        Storage::disk('public')->assertMissing($clonedPath);
        Storage::disk('public')->assertExists('seminars/attachments/original-slide.pdf');
    }

    public function test_organizer_can_manage_seminars_and_dashboard_but_cannot_access_system_admin_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $organizer = User::factory()->create(['role' => 'organizer']);
        $student = User::factory()->create(['role' => 'user']);
        $cat = Category::create(['name' => 'Công nghệ phần mềm']);

        // Ban tổ chức được tạo mới, xem dashboard thống kê và điều hành seminar
        // đồng thời giao diện KHÔNG hiển thị liên kết chỉ dành cho Quản trị viên (tránh lỗi 403)
        $this->actingAs($organizer)
            ->get(route('admin.seminars.create'))
            ->assertOk()
            ->assertDontSee(route('admin.categories.index'));

        $this->actingAs($admin)
            ->get(route('admin.seminars.create'))
            ->assertOk()
            ->assertSee(route('admin.categories.index'));

        $createRes = $this->actingAs($organizer)->post(route('admin.seminars.store'), [
            'title' => 'Hội thảo do Ban tổ chức tạo',
            'category_id' => $cat->id,
            'speaker' => 'TS. Điều Phối',
            'location' => 'Hội trường C7',
            'description' => 'Nội dung chuyên đề',
            'starts_at' => now()->addDays(4)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(4)->addHours(2)->format('Y-m-d\TH:i'),
            'register_until' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'capacity' => 80,
            'training_points' => 4,
            'status' => 'open',
        ]);
        $createRes->assertRedirect();
        $createdSeminar = Seminar::where('title', 'Hội thảo do Ban tổ chức tạo')->firstOrFail();
        $this->assertDatabaseHas('seminars', [
            'title' => 'Hội thảo do Ban tổ chức tạo',
            'created_by' => $organizer->id,
        ]);

        // Tạo 1 lượt đăng ký để kiểm tra bảng top sinh viên trên Dashboard
        Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $createdSeminar->id,
            'status' => 'registered',
        ]);

        $this->actingAs($organizer)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($student->name)
            ->assertDontSee(route('admin.users.show', $student));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.users.show', $student));

        // CTV điểm danh không bị render các modal thêm/nhập/gửi mail hàng loạt của BTC
        $staff = User::factory()->create(['role' => 'staff']);
        $this->actingAs($staff)
            ->get(route('admin.seminars.show', $createdSeminar))
            ->assertOk()
            ->assertSee('id="qrScannerModal"', false)
            ->assertDontSee('id="modalAddAttendee"', false)
            ->assertDontSee('id="modalImportCsv"', false)
            ->assertDontSee('id="modalBulkEmail"', false);

        // Ban tổ chức KHÔNG được truy cập nhóm quản trị hệ thống (người dùng, chủ đề, nhật ký)
        $this->actingAs($organizer)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($organizer)->get(route('admin.users.show', $student))->assertForbidden();
        $this->actingAs($organizer)->patch(route('admin.users.toggle-role', $student), ['role' => 'admin'])->assertForbidden();
        $this->actingAs($organizer)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($organizer)->post(route('admin.categories.store'), ['name' => 'Chủ đề lậu'])->assertForbidden();
        $this->actingAs($organizer)->get(route('admin.logs.index'))->assertForbidden();

        // Quản trị viên (Admin) được phân quyền sang Ban tổ chức (organizer) và truy cập đầy đủ quản trị hệ thống
        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-role', $student), ['role' => 'organizer'])
            ->assertRedirect();
        $this->assertSame('organizer', $student->fresh()->role);
        $this->assertTrue($student->fresh()->isOrganizer());
        $this->assertTrue($student->fresh()->canManageSeminars());
        $this->assertTrue($student->fresh()->canCheckIn());
        $this->assertFalse($student->fresh()->isAdmin());
    }

    public function test_seminar_store_rejects_unsafe_meeting_url_and_disallowed_attachment_mimes(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $basePayload = [
            'title' => 'Seminar Kiểm Tra Bảo Mật Upload',
            'speaker' => 'TS. An Toàn',
            'location' => 'Phòng B1',
            'description' => 'Mô tả bảo mật',
            'starts_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(3)->addHours(2)->format('Y-m-d\TH:i'),
            'register_until' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'capacity' => 50,
            'status' => 'open',
        ];

        $this->actingAs($admin)
            ->post(route('admin.seminars.store'), $basePayload + [
                'meeting_url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('meeting_url');

        $phpFile = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');
        $this->actingAs($admin)
            ->post(route('admin.seminars.store'), $basePayload + [
                'attachment' => $phpFile,
            ])
            ->assertSessionHasErrors('attachment');

        $htmlFile = UploadedFile::fake()->create('xss.html', 10, 'text/html');
        $this->actingAs($admin)
            ->post(route('admin.seminars.store'), $basePayload + [
                'attachment' => $htmlFile,
            ])
            ->assertSessionHasErrors('attachment');

        $pdfFile = UploadedFile::fake()->create('tai-lieu.pdf', 100, 'application/pdf');
        $this->actingAs($admin)
            ->post(route('admin.seminars.store'), $basePayload + [
                'meeting_url' => 'https://meet.google.com/safe-room',
                'attachment' => $pdfFile,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();
    }

    public function test_csv_exports_sanitize_formulas_and_dashboard_shows_uncategorized_seminars(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'role' => 'user',
            'name' => '=CMD|"/C calc"!A0',
            'student_code' => '+110124142',
            'phone' => '0912345678',
        ]);

        $seminar = Seminar::create([
            'title' => '@SUM(1+1) Seminar Không Phân Loại',
            'category_id' => null,
            'created_by' => $admin->id,
            'speaker' => '-Diễn giả Test',
            'location' => 'Phòng A1',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 50,
            'training_points' => 3,
            'status' => 'open',
        ]);

        Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
            'status' => 'attended',
            'checked_in_at' => now(),
        ]);

        // Dashboard phải hiển thị nhóm Chưa phân loại cho seminar category_id = null
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Chưa phân loại');

        // Kiểm tra cả 3 endpoint CSV đều khử formula injection và không dùng ="..." cho số điện thoại
        $attendeesCsv = $this->actingAs($admin)->get(route('admin.seminars.export', $seminar))->streamedContent();
        $this->assertStringContainsString("'=CMD|", $attendeesCsv);
        $this->assertStringContainsString("'+110124142", $attendeesCsv);
        $this->assertStringContainsString("'0912345678", $attendeesCsv);
        $this->assertStringNotContainsString('="0912345678"', $attendeesCsv);

        $seminarsCsv = $this->actingAs($admin)->get(route('admin.dashboard.export-seminars'))->streamedContent();
        $this->assertStringContainsString("'@SUM(1+1)", $seminarsCsv);
        $this->assertStringContainsString("'-Diễn giả Test", $seminarsCsv);

        $studentsCsv = $this->actingAs($admin)->get(route('admin.dashboard.export-students'))->streamedContent();
        $this->assertStringContainsString("'=CMD|", $studentsCsv);
        $this->assertStringContainsString("'@SUM(1+1)", $studentsCsv);
        $this->assertStringContainsString("'0912345678", $studentsCsv);
        $this->assertStringNotContainsString('="0912345678"', $studentsCsv);
    }

    public function test_csv_import_keeps_vietnamese_name_on_row_1_matches_email_case_insensitive_and_skips_too_long_rows(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create([
            'name' => 'Người Dùng Hoa Thường',
            'email' => 'Existing.User@Test.com',
            'role' => 'user',
        ]);

        $seminar = Seminar::create([
            'title' => 'Seminar Import Edge Cases',
            'created_by' => $admin->id,
            'speaker' => 'TS. Import',
            'location' => 'Phòng I2',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        $tooLongName = str_repeat('A', 120);
        $csvContent = "Nguyễn Văn Thọ,tho.nguyen@test.com,110124200,0911111222\n"
            ."Người Dùng Trùng Hoa Thường,existing.user@test.com,110124201,0911111333\n"
            ."{$tooLongName},toolong@test.com,110124202,0911111444\n";
        $file = UploadedFile::fake()->createWithContent('edge.csv', $csvContent);

        $this->actingAs($admin)
            ->post(route('admin.seminars.registrations.import', $seminar), ['csv_file' => $file])
            ->assertSessionHas('ok');

        $this->assertDatabaseHas('users', ['email' => 'tho.nguyen@test.com', 'name' => 'Nguyễn Văn Thọ']);
        $this->assertSame(2, $seminar->registrations()->count());
        $this->assertDatabaseMissing('users', ['email' => 'toolong@test.com']);
    }
}
