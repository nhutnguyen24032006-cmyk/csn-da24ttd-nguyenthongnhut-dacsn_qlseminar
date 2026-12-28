<?php

namespace Tests\Feature\Seminars;

use App\Models\Category;
use App\Models\Feedback;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\SeminarQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSeminarTest extends TestCase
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

        $student = User::factory()->create(['role' => 'user']);

        // Khách chưa đăng nhập vào trang gốc '/' thấy màn hình chào mừng và có lối vào xem lịch hội thảo
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Kết nối Tri thức.')
            ->assertSee('Đăng nhập ngay')
            ->assertSee('Xem lịch hội thảo')
            ->assertDontSee('Hội thảo AI 2026');

        // Khách chưa đăng nhập bấm "Lịch hội thảo" (/seminars) xem được đầy đủ các buổi hội thảo đang có
        $this->get(route('seminars.index'))
            ->assertStatus(200)
            ->assertSee('Hội thảo AI 2026')
            ->assertSee('TS. Nhứt')
            ->assertDontSee('Kết nối Tri thức.');

        // Người dùng đã đăng nhập vào thẳng trang seminar chính, bỏ qua màn hình chào mừng
        $response = $this->actingAs($student)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Hội thảo AI 2026');
        $response->assertDontSee('Kết nối Tri thức.');
    }

    public function test_public_can_filter_seminars_by_status_and_sort(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Seminar::create([
            'title' => 'Seminar Sắp Tới',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả 1',
            'location' => 'Phòng A1',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(5),
            'ends_at' => now()->addDays(5)->addHours(2),
            'register_until' => now()->addDays(4),
            'capacity' => 30,
            'status' => 'open',
        ]);

        Seminar::create([
            'title' => 'Seminar Đã Kết Thúc',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả 2',
            'location' => 'Phòng A2',
            'description' => 'Mô tả',
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->subDays(5)->addHours(2),
            'register_until' => now()->subDays(6),
            'capacity' => 30,
            'status' => 'open',
        ]);

        // Khách chưa đăng nhập vẫn lọc được seminar theo trạng thái ở /seminars và /?status=...
        $this->get(route('seminars.index', ['status' => 'open']))
            ->assertStatus(200)
            ->assertSee('Seminar Sắp Tới')
            ->assertDontSee('Seminar Đã Kết Thúc');

        $this->get(route('seminars.index', ['status' => 'ended']))
            ->assertStatus(200)
            ->assertSee('Seminar Đã Kết Thúc')
            ->assertDontSee('Seminar Sắp Tới');

        $this->get('/?status=open')
            ->assertStatus(200)
            ->assertSee('Seminar Sắp Tới')
            ->assertDontSee('Seminar Đã Kết Thúc');

        $student = User::factory()->create(['role' => 'user']);

        $this->actingAs($student)->get('/?status=open')
            ->assertStatus(200)
            ->assertSee('Seminar Sắp Tới')
            ->assertDontSee('Seminar Đã Kết Thúc');

        $this->actingAs($student)->get('/?status=ended')
            ->assertStatus(200)
            ->assertSee('Seminar Đã Kết Thúc')
            ->assertDontSee('Seminar Sắp Tới');
    }

    public function test_draft_seminar_is_hidden_from_public_and_visible_to_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);

        $draft = Seminar::create([
            'title' => 'Seminar Bản Nháp Nội Bộ',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả Nháp',
            'location' => 'Phòng Nháp',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(2),
            'register_until' => now()->addDays(2),
            'capacity' => 30,
            'status' => 'draft',
        ]);

        // Bị ẩn trên trang danh sách đối với cả khách và sinh viên thông thường
        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('Seminar Bản Nháp Nội Bộ');
        $this->get(route('seminars.index'))
            ->assertStatus(200)
            ->assertDontSee('Seminar Bản Nháp Nội Bộ');
        $this->actingAs($student)->get('/')
            ->assertStatus(200)
            ->assertDontSee('Seminar Bản Nháp Nội Bộ');

        // Trả về 404 ở trang chi tiết công khai đối với khách và người dùng thường
        $this->get(route('seminars.show', $draft))->assertStatus(404);
        $this->actingAs($student)->get(route('seminars.show', $draft))->assertStatus(404);

        // Hiển thị bình thường với quản trị viên
        $this->actingAs($admin)->get(route('seminars.show', $draft))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.seminars.index', ['status' => 'draft']))
            ->assertStatus(200)
            ->assertSee('Seminar Bản Nháp Nội Bộ');
    }

    public function test_database_seeder_is_idempotent_and_populates_demo_data(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(10, User::count());
        $this->assertSame(5, Category::count());
        $this->assertSame(8, Seminar::count());
        $this->assertGreaterThan(0, Registration::whereNotNull('checked_in_at')->count());
        $this->assertGreaterThan(0, Feedback::count());
        $this->assertGreaterThan(0, SeminarQuestion::count());
    }

    public function test_home_hero_featured_card_prioritizes_upcoming_ongoing_and_fallback(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $cat = Category::create(['name' => 'Công nghệ thông tin']);

        // Khách chưa đăng nhập chỉ thấy màn hình chào mừng, không thấy thẻ tiêu điểm nổi bật
        $this->get('/')
            ->assertOk()
            ->assertSee('Kết nối Tri thức.')
            ->assertDontSee('apple-featured-card');

        // Tầng 3: đã đăng nhập nhưng không có seminar mở/sắp diễn ra -> hiển thị thẻ tổng quan dự phòng
        $this->actingAs($student)->get('/')
            ->assertOk()
            ->assertDontSee('Kết nối Tri thức.')
            ->assertSee('Lịch chuyên đề đợt tiếp theo đang được Khoa CNTT chuẩn bị')
            ->assertSee('Xem seminar đã tổ chức');

        // Tầng 2: seminar đang diễn ra vẫn cho phép đăng ký -> hiển thị thẻ đếm ngược đang mở đăng ký
        $ongoing = Seminar::create([
            'category_id' => $cat->id,
            'created_by' => $admin->id,
            'title' => 'Seminar Đang Mở Đăng Ký',
            'description' => 'Mô tả buổi đang mở đăng ký.',
            'speaker' => 'ThS. Khoa',
            'location' => 'Phòng B1.201',
            'starts_at' => now()->subDays(2),
            'ends_at' => now()->addDays(10),
            'register_until' => now()->addDays(5),
            'capacity' => 60,
            'training_points' => 4,
            'status' => 'open',
        ]);

        $this->actingAs($student)->get('/')
            ->assertOk()
            ->assertSee('Sự kiện sắp diễn ra')
            ->assertSee('Đang mở đăng ký')
            ->assertSee('Thời gian còn lại để đăng ký')
            ->assertSee('Seminar Đang Mở Đăng Ký')
            ->assertSee('Lưu lịch');

        // Tầng 1: seminar sắp diễn ra được ưu tiên hiển thị hơn seminar đang diễn ra
        Seminar::create([
            'category_id' => $cat->id,
            'created_by' => $admin->id,
            'title' => 'Seminar Sắp Khai Mạc',
            'description' => 'Mô tả buổi sắp diễn ra.',
            'speaker' => 'TS. Lam',
            'location' => 'Hội trường C7',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(2),
            'register_until' => now()->addDays(2),
            'capacity' => 80,
            'training_points' => 5,
            'status' => 'open',
        ]);

        $this->actingAs($student)->get('/')
            ->assertOk()
            ->assertSee('Sắp diễn ra tiếp theo')
            ->assertSee('Đếm ngược giờ khai mạc')
            ->assertSee('Seminar Sắp Khai Mạc');

        // Khi lọc dữ liệu, thẻ tiêu điểm sẽ ẩn đi để kết quả tìm kiếm hiện lên ngay lập tức
        $this->actingAs($student)->get('/?q=Laravel')
            ->assertOk()
            ->assertDontSee('id="heroSpotCountdown"', false)
            ->assertDontSee('Sắp diễn ra tiếp theo');

        $this->assertModelExists($ongoing);
    }
}
