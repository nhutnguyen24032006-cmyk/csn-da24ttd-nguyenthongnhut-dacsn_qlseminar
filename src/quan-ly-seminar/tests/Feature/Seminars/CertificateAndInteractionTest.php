<?php

namespace Tests\Feature\Seminars;

use App\Models\Registration;
use App\Models\Seminar;
use App\Models\SeminarQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CertificateAndInteractionTest extends TestCase
{
    use RefreshDatabase;

    public function test_certificate_and_post_seminar_feedback_require_check_in(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user', 'name' => 'Phạm Chứng Nhận']);
        $seminar = Seminar::create([
            'title' => 'Seminar Chứng Nhận & Đánh Giá',
            'created_by' => $admin->id,
            'speaker' => 'Diễn giả Cert',
            'location' => 'Hội trường Cert',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(1),
            'ends_at' => now()->addDays(1)->addHours(2),
            'register_until' => now(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        $reg = Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
            'status' => 'registered',
        ]);

        // Trước khi điểm danh: không thể xem giấy chứng nhận hoặc gửi đánh giá
        $this->actingAs($student)
            ->get(route('seminars.certificate', $seminar))
            ->assertStatus(403);

        $this->actingAs($student)
            ->post(route('seminars.feedback.store', $seminar), [
                'rating' => 5,
                'comment' => 'Rất bổ ích',
            ])
            ->assertSessionHas('err');

        // Sau khi điểm danh: có thể xem giấy chứng nhận và gửi đánh giá
        $reg->checkIn();

        $this->actingAs($student)
            ->get(route('seminars.certificate', $seminar))
            ->assertStatus(200)
            ->assertSee('GIẤY CHỨNG NHẬN')
            ->assertSee('Phạm Chứng Nhận');

        $this->actingAs($student)
            ->post(route('seminars.feedback.store', $seminar), [
                'rating' => 5,
                'comment' => 'Nội dung thực tế, diễn giả nhiệt tình!',
            ])
            ->assertSessionHas('ok');

        $this->assertDatabaseHas('feedbacks', [
            'seminar_id' => $seminar->id,
            'user_id' => $student->id,
            'rating' => 5,
        ]);

        // Kiểm thử thêm chức năng tải tệp lịch .ics
        $this->get(route('seminars.calendar', $seminar))
            ->assertStatus(200)
            ->assertSee('BEGIN:VCALENDAR');
    }

    public function test_extended_features_training_points_cohort_restriction_approval_checkout_qa_and_api(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $matchedStudent = User::factory()->create(['role' => 'user', 'student_code' => '110124055']);
        $unmatchedStudent = User::factory()->create(['role' => 'user', 'student_code' => '999999001']);

        $seminar = Seminar::create([
            'title' => 'Seminar Điểm Rèn Luyện & Duyệt Đăng Ký',
            'created_by' => $admin->id,
            'speaker' => 'PGS. TS. Mở Rộng',
            'speaker_bio' => 'Chuyên gia AI với 15 năm kinh nghiệm',
            'location' => 'Hội trường Lớn',
            'description' => 'Mô tả chuyên đề',
            'agenda' => "14:00 - Đón khách\n14:30 - Báo cáo chính",
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 40,
            'training_points' => 5,
            'target_cohort' => '110124, B20',
            'requires_approval' => true,
            'status' => 'open',
        ]);

        // Từ chối sinh viên không thuộc khóa đối tượng cho phép
        $this->actingAs($unmatchedStudent)
            ->post(route('seminars.register', $seminar))
            ->assertSessionHas('err');
        $this->assertDatabaseMissing('registrations', ['user_id' => $unmatchedStudent->id]);

        // Sinh viên đúng đối tượng được đăng ký với trạng thái chờ duyệt ('pending')
        $this->actingAs($matchedStudent)
            ->post(route('seminars.register', $seminar))
            ->assertSessionHas('ok');
        $reg = Registration::where('user_id', $matchedStudent->id)->first();
        $this->assertNotNull($reg);
        $this->assertEquals('pending', $reg->status);

        // Quản trị viên phê duyệt đơn đăng ký
        $this->actingAs($admin)
            ->post(route('admin.seminars.registrations.approve', [$seminar, $reg]))
            ->assertSessionHas('ok');
        $this->assertEquals('registered', $reg->fresh()->status);

        // Quản trị viên thực hiện check-in và check-out cho sinh viên
        $this->actingAs($admin)
            ->post(route('admin.seminars.registrations.checkin', [$seminar, $reg]))
            ->assertSessionHas('ok');
        $this->actingAs($admin)
            ->post(route('admin.seminars.registrations.checkout', [$seminar, $reg]))
            ->assertSessionHas('ok');
        $this->assertNotNull($reg->fresh()->checked_out_at);

        // Kiểm tra cộng dồn điểm rèn luyện tại trang Seminar của tôi
        $this->actingAs($matchedStudent)
            ->get(route('seminars.my'))
            ->assertStatus(200)
            ->assertSee('+5');

        // Hỏi đáp Q&A: sinh viên đặt câu hỏi, bình chọn và quản trị viên trả lời
        $this->actingAs($matchedStudent)
            ->post(route('seminars.questions.store', $seminar), [
                'question' => 'Làm sao để bắt đầu nghiên cứu LLM từ năm 2?',
            ])
            ->assertSessionHas('ok');

        $question = SeminarQuestion::first();
        $this->assertNotNull($question);

        $this->actingAs($matchedStudent)
            ->post(route('seminars.questions.upvote', [$seminar, $question]))
            ->assertSessionHas('ok');
        $this->assertEquals(1, $question->fresh()->upvotes);

        $this->actingAs($admin)
            ->post(route('seminars.questions.answer', [$seminar, $question]), [
                'answer' => 'Hãy nắm vững đại số tuyến tính và lập trình Python trước.',
            ])
            ->assertSessionHas('ok');
        $this->assertNotNull($question->fresh()->answered_at);

        // Kiểm thử các đường dẫn REST API công khai (chuẩn hóa qua SeminarResource)
        $apiIndex = $this->getJson(route('api.seminars.index'))
            ->assertStatus(200)
            ->assertJsonFragment(['title' => 'Seminar Điểm Rèn Luyện & Duyệt Đăng Ký'])
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'seats_left', 'average_rating', 'status'],
                ],
            ]);
        $this->assertArrayNotHasKey('created_by', $apiIndex->json('data.0'));

        $this->getJson(route('api.seminars.show', $seminar))
            ->assertStatus(200)
            ->assertJsonPath('data.training_points', 5)
            ->assertJsonPath('data.speaker_bio', 'Chuyên gia AI với 15 năm kinh nghiệm');
    }

    public function test_public_certificate_verification_validates_checked_in_and_invalid_codes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'role' => 'user',
            'name' => 'Nguyễn Thống Nhứt',
            'student_code' => '110124142',
        ]);

        $seminar = Seminar::create([
            'title' => 'Chuyên đề Xác Thực Chứng Nhận Số',
            'created_by' => $admin->id,
            'speaker' => 'TS. Trần Văn Hải',
            'location' => 'Hội trường B1',
            'description' => 'Mô tả',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->subDay()->addHours(2),
            'register_until' => now()->subDays(2),
            'capacity' => 50,
            'training_points' => 5,
            'status' => 'open',
        ]);

        $reg = Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $seminar->id,
            'status' => 'registered',
        ]);

        $certCode = 'CERT-'.$seminar->id.'-'.str_pad((string) $reg->id, 5, '0', STR_PAD_LEFT);

        // Chưa điểm danh -> chứng nhận chưa hợp lệ
        $this->get(route('seminars.verify-certificate', ['code' => $certCode]))
            ->assertOk()
            ->assertSee('Không tìm thấy giấy chứng nhận hợp lệ');

        // Đã điểm danh -> xác thực hợp lệ công khai
        $reg->checkIn();

        $this->get(route('seminars.verify-certificate', ['code' => strtolower($certCode)]))
            ->assertOk()
            ->assertSee('Chứng nhận hợp lệ')
            ->assertSee('Nguyễn Thống Nhứt')
            ->assertSee('110124142')
            ->assertSee('Chuyên đề Xác Thực Chứng Nhận Số');

        // Mã chứng nhận giả mạo -> không hợp lệ
        $this->get(route('seminars.verify-certificate', ['code' => 'CERT-9999-99999']))
            ->assertOk()
            ->assertSee('Không tìm thấy giấy chứng nhận hợp lệ');
    }

    public function test_student_transcript_and_schedule_overlap_warning(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'role' => 'user',
            'name' => 'Sinh Viên Bảng Kê ĐRL',
            'student_code' => '110124888',
        ]);

        $attendedSeminar = Seminar::create([
            'title' => 'Seminar Đã Tham Dự Học Kỳ 1',
            'created_by' => $admin->id,
            'speaker' => 'TS. Minh',
            'location' => 'Phòng B1.201',
            'description' => 'Mô tả',
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->subDays(5)->addHours(2),
            'register_until' => now()->subDays(6),
            'capacity' => 40,
            'training_points' => 4,
            'status' => 'open',
        ]);

        $overlapA = Seminar::create([
            'title' => 'Seminar Sáng Thứ Bảy Ca 1',
            'created_by' => $admin->id,
            'speaker' => 'ThS. Khoa',
            'location' => 'Phòng B1.101',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(4)->setTime(8, 0),
            'ends_at' => now()->addDays(4)->setTime(10, 30),
            'register_until' => now()->addDays(3),
            'capacity' => 40,
            'training_points' => 3,
            'status' => 'open',
        ]);

        $overlapB = Seminar::create([
            'title' => 'Seminar Trùng Giờ Sáng Thứ Bảy',
            'created_by' => $admin->id,
            'speaker' => 'ThS. Hùng',
            'location' => 'Phòng B2.202',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(4)->setTime(9, 30),
            'ends_at' => now()->addDays(4)->setTime(11, 30),
            'register_until' => now()->addDays(3),
            'capacity' => 40,
            'training_points' => 3,
            'status' => 'open',
        ]);

        Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $attendedSeminar->id,
            'status' => 'attended',
            'checked_in_at' => now()->subDays(5),
        ]);

        Registration::create([
            'user_id' => $student->id,
            'seminar_id' => $overlapA->id,
            'status' => 'registered',
        ]);

        // Bảng điểm rèn luyện chỉ bao gồm các seminar đã điểm danh tham dự
        $this->actingAs($student)
            ->get(route('seminars.transcript'))
            ->assertOk()
            ->assertSee('BẢNG KÊ MINH CHỨNG THAM DỰ SEMINAR HỌC THUẬT')
            ->assertSee('Seminar Đã Tham Dự Học Kỳ 1')
            ->assertDontSee('Seminar Sáng Thứ Bảy Ca 1')
            ->assertSee('+4');

        // Cảnh báo trùng lịch xuất hiện trên trang chi tiết seminar bị trùng giờ
        $this->actingAs($student)
            ->get(route('seminars.show', $overlapB))
            ->assertOk()
            ->assertSee('Lưu ý trùng lịch:')
            ->assertSee('Seminar Sáng Thứ Bảy Ca 1');
    }

    public function test_qa_upvote_persists_in_ui_after_cache_flush_and_draft_or_cancelled_blocked(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);

        $openSeminar = Seminar::create([
            'title' => 'Seminar Q&A Bền Vững',
            'created_by' => $admin->id,
            'speaker' => 'TS. QA',
            'location' => 'Phòng B1',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 30,
            'status' => 'open',
        ]);

        $question = SeminarQuestion::create([
            'seminar_id' => $openSeminar->id,
            'user_id' => $admin->id,
            'question' => 'Câu hỏi kiểm tra nút upvote trên giao diện?',
        ]);

        $this->actingAs($student)
            ->post(route('seminars.questions.upvote', [$openSeminar, $question]))
            ->assertSessionHas('ok');

        Cache::flush();

        $this->actingAs($student)
            ->get(route('seminars.show', $openSeminar))
            ->assertOk()
            ->assertSee('Bạn đã bình chọn câu hỏi này')
            ->assertSee('btn-primary', false)
            ->assertSee('disabled', false);

        // Chặn sinh viên đặt câu hỏi / upvote vào bản nháp (draft)
        $draftSeminar = Seminar::create([
            'title' => 'Seminar Nháp Q&A',
            'created_by' => $admin->id,
            'speaker' => 'TS. Nháp',
            'location' => 'Phòng Nháp',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(2),
            'register_until' => now()->addDays(2),
            'capacity' => 30,
            'status' => 'draft',
        ]);

        $draftQuestion = SeminarQuestion::create([
            'seminar_id' => $draftSeminar->id,
            'user_id' => $admin->id,
            'question' => 'Câu hỏi trong bản nháp?',
        ]);

        $this->actingAs($student)
            ->post(route('seminars.questions.store', $draftSeminar), ['question' => 'Thử gửi vào nháp'])
            ->assertNotFound();

        $this->actingAs($student)
            ->post(route('seminars.questions.upvote', [$draftSeminar, $draftQuestion]))
            ->assertNotFound();

        // Từ chối đặt câu hỏi vào seminar đã hủy (cancelled)
        $cancelledSeminar = Seminar::create([
            'title' => 'Seminar Đã Hủy Q&A',
            'created_by' => $admin->id,
            'speaker' => 'TS. Hủy',
            'location' => 'Phòng Hủy',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(3)->addHours(2),
            'register_until' => now()->addDays(2),
            'capacity' => 30,
            'status' => 'cancelled',
        ]);

        $this->actingAs($student)
            ->post(route('seminars.questions.store', $cancelledSeminar), ['question' => 'Thử gửi vào seminar hủy'])
            ->assertSessionHas('err');
    }

    public function test_public_api_is_stateless_and_returns_no_session_cookie(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Seminar::create([
            'title' => 'Seminar API Stateless',
            'created_by' => $admin->id,
            'speaker' => 'TS. API',
            'location' => 'Phòng API',
            'description' => 'Mô tả',
            'starts_at' => now()->addDays(2),
            'ends_at' => now()->addDays(2)->addHours(2),
            'register_until' => now()->addDay(),
            'capacity' => 50,
            'status' => 'open',
        ]);

        $response = $this->getJson('/api/v1/seminars')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Seminar API Stateless'])
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'seats_left', 'average_rating', 'status'],
                ],
            ]);

        $sessionCookieName = config('session.cookie');
        $response->assertCookieMissing($sessionCookieName);
    }
}
