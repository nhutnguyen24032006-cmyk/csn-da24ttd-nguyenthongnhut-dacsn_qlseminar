<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\SeminarQuestion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder khởi tạo dữ liệu mẫu idempotent cho toàn hệ thống SeminarHub TVU:
 * tài khoản Admin/Staff/Sinh viên, chủ đề, seminar đã qua & sắp tới, đăng ký, đánh giá và Q&A.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Chạy seeder nạp dữ liệu mẫu (an toàn khi chạy lại nhiều lần nhờ `firstOrCreate`).
     */
    public function run(): void
    {
        $password = Hash::make('123456');

        $admin = User::firstOrCreate(
            ['email' => 'admin@seminar.test'],
            ['name' => 'Quản trị viên', 'password' => $password, 'role' => 'admin', 'is_active' => true]
        );

        User::firstOrCreate(
            ['email' => 'btc@seminar.test'],
            ['name' => 'Ban tổ chức', 'password' => $password, 'role' => 'organizer', 'is_active' => true]
        );

        User::firstOrCreate(
            ['email' => 'staff@seminar.test'],
            ['name' => 'CTV Điểm danh', 'password' => $password, 'role' => 'staff', 'is_active' => true]
        );

        $studentSpecs = [
            ['sinhvien@seminar.test', 'Nguyễn Văn A', '110124001', '0900000000'],
            ['110124142@st.tvu.edu.vn', 'Nguyễn Thống Nhứt', '110124142', '0387878331'],
            ['linh.tran@st.tvu.edu.vn', 'Trần Thị Mỹ Linh', '110124002', '0912345002'],
            ['minh.le@st.tvu.edu.vn', 'Lê Hoàng Minh', '110124003', '0912345003'],
            ['phuc.pham@st.tvu.edu.vn', 'Phạm Gia Phúc', '110124004', '0912345004'],
            ['vy.vo@st.tvu.edu.vn', 'Võ Ngọc Tường Vy', '110124005', '0912345005'],
            ['khang.dang@st.tvu.edu.vn', 'Đặng Quốc Khang', '110123018', '0912345006'],
        ];

        $students = collect($studentSpecs)->map(fn (array $s): User => User::firstOrCreate(
            ['email' => $s[0]],
            [
                'name' => $s[1],
                'password' => $password,
                'role' => 'user',
                'student_code' => $s[2],
                'phone' => $s[3],
                'is_active' => true,
            ]
        ));

        $cats = collect([
            'Công nghệ thông tin',
            'Trí tuệ nhân tạo',
            'Khởi nghiệp',
            'Kỹ năng nghiên cứu',
            'An toàn thông tin',
        ])->map(fn (string $name): Category => Category::firstOrCreate(['name' => $name]));

        // Nhóm các buổi seminar đã tổ chức ở các tháng trước để Dashboard thống kê có số liệu lịch sử thực tế
        $pastRows = [
            [
                'title' => 'Nhập môn Git, GitHub và quy trình làm việc nhóm hiệu quả',
                'speaker' => 'ThS. Nguyễn Minh Trí',
                'speaker_bio' => 'Giảng viên bộ môn Công nghệ phần mềm, 8 năm kinh nghiệm triển khai dự án doanh nghiệp.',
                'category_idx' => 0,
                'location' => 'Phòng B1.201',
                'days_offset' => -45,
                'capacity' => 60,
                'training_points' => 3,
                'agenda' => "14:00 - 14:15: Khai mạc và giới thiệu quy trình Git Flow\n14:15 - 15:15: Thực hành nhánh, Pull Request và xử lý xung đột\n15:15 - 16:00: Hỏi đáp và tổng kết",
            ],
            [
                'title' => 'Ứng dụng Machine Learning trong phân tích dữ liệu học thuật',
                'speaker' => 'TS. Nguyễn Nhứt Lam',
                'speaker_bio' => 'Tiến sĩ Khoa học Máy tính, chuyên sâu về Học máy và Khai phá dữ liệu.',
                'category_idx' => 1,
                'location' => 'Hội trường C7',
                'days_offset' => -20,
                'capacity' => 80,
                'training_points' => 5,
                'agenda' => "14:00 - 14:20: Tổng quan bài toán phân tích dữ liệu\n14:20 - 15:20: Demo xây dựng mô hình dự đoán bằng Python\n15:20 - 16:00: Trao đổi cùng sinh viên nghiên cứu",
            ],
            [
                'title' => 'Phương pháp tìm kiếm tài liệu và viết tổng quan nghiên cứu',
                'speaker' => 'PGS.TS. Phạm Thị Hương',
                'speaker_bio' => 'Chủ nhiệm nhiều đề tài NCKH cấp trường và cấp tỉnh.',
                'category_idx' => 3,
                'location' => 'Phòng B2.104',
                'days_offset' => -7,
                'capacity' => 50,
                'training_points' => 4,
                'agenda' => "14:00 - 14:30: Khai thác IEEE Xplore, Google Scholar, Scopus\n14:30 - 15:30: Quản lý trích dẫn với Zotero và cấu trúc báo cáo\n15:30 - 16:00: Giải đáp thắc mắc đồ án cơ sở ngành",
            ],
        ];

        $pastSeminars = collect();
        foreach ($pastRows as $row) {
            $start = now()->addDays($row['days_offset'])->setTime(14, 0);
            $seminar = Seminar::firstOrCreate(
                ['title' => $row['title']],
                [
                    'category_id' => $cats[$row['category_idx']]->id,
                    'created_by' => $admin->id,
                    'speaker' => $row['speaker'],
                    'speaker_bio' => $row['speaker_bio'],
                    'location' => $row['location'],
                    'description' => "Buổi chuyên đề học thuật do Khoa Công nghệ thông tin tổ chức.\nSinh viên tham dự đầy đủ và điểm danh hợp lệ sẽ được ghi nhận điểm rèn luyện và cấp giấy chứng nhận trực tuyến.",
                    'agenda' => $row['agenda'],
                    'starts_at' => $start,
                    'ends_at' => $start->copy()->addHours(2),
                    'register_until' => $start->copy()->subDay(),
                    'capacity' => $row['capacity'],
                    'training_points' => $row['training_points'],
                    'status' => 'open',
                ]
            );
            $pastSeminars->push($seminar);
        }

        // Tạo dữ liệu điểm danh, đánh giá sao và hỏi đáp Q&A mẫu cho các buổi seminar đã kết thúc
        $feedbackComments = [
            'Nội dung trình bày rất thực tế, diễn giả giải thích dễ hiểu và nhiệt tình.',
            'Buổi seminar giúp mình nắm rõ quy trình làm đồ án và có thêm tài liệu hữu ích.',
            'Hội trường tổ chức chuyên nghiệp, phần điểm danh bằng mã QR rất nhanh gọn.',
            'Kiến thức bám sát thực tiễn ngành CNTT, mong khoa tổ chức thêm nhiều chuyên đề tương tự.',
        ];

        foreach ($pastSeminars as $sIdx => $seminar) {
            $participantSlice = $students->take($sIdx === 1 ? 7 : ($sIdx === 0 ? 5 : 6));
            foreach ($participantSlice as $uIdx => $student) {
                $didAttend = $uIdx < ($participantSlice->count() - 1);
                $registeredAt = $seminar->register_until->copy()->subDays(3)->addHours($uIdx * 3 + 1)->addMinutes($uIdx * 7);
                $reg = Registration::firstOrCreate(
                    ['user_id' => $student->id, 'seminar_id' => $seminar->id],
                    [
                        'status' => $didAttend ? 'attended' : 'registered',
                        'checked_in_at' => $didAttend ? $seminar->starts_at->copy()->subMinutes(10) : null,
                        'checked_out_at' => $didAttend ? $seminar->ends_at->copy()->subMinutes(5) : null,
                        'created_at' => $registeredAt,
                        'updated_at' => $didAttend ? $seminar->ends_at->copy()->subMinutes(5) : $registeredAt,
                    ]
                );

                if ($didAttend && $uIdx < 4) {
                    Feedback::firstOrCreate(
                        ['seminar_id' => $seminar->id, 'user_id' => $student->id],
                        [
                            'rating' => $uIdx === 3 ? 4 : 5,
                            'comment' => $feedbackComments[$uIdx % count($feedbackComments)],
                        ]
                    );
                }
            }

            SeminarQuestion::firstOrCreate(
                [
                    'seminar_id' => $seminar->id,
                    'user_id' => $students[0]->id,
                    'question' => 'Tài liệu slide của buổi chuyên đề có thể tải lại ở đâu ạ?',
                ],
                [
                    'answer' => 'Ban tổ chức đã đính kèm trực tiếp ngay trên trang chi tiết buổi seminar để sinh viên tải về tham khảo.',
                    'answered_at' => $seminar->ends_at->copy()->addHour(),
                    'upvotes' => 4 + $sIdx,
                ]
            );
        }

        // Nhóm các buổi seminar sắp diễn ra đang mở đăng ký
        $upcomingRows = [
            [
                'title' => 'Xây dựng website với Laravel từ con số 0',
                'speaker' => 'ThS. Trần Minh Khoa',
                'speaker_bio' => 'Chuyên gia phát triển web Full-stack Laravel & Vue.js.',
                'category_idx' => 0,
                'location' => 'Phòng B1.201',
                'meeting_url' => 'https://meet.google.com/seminar-laravel-cntt',
                'days' => 3,
                'capacity' => 60,
                'training_points' => 4,
                'target_cohort' => null,
                'requires_approval' => false,
                'agenda' => "14:00 - 14:20: Kiến trúc MVC và vòng đời Request trong Laravel\n14:20 - 15:20: Xây dựng CRUD với Eloquent ORM và MySQL\n15:20 - 16:00: Hỏi đáp và chia sẻ kinh nghiệm làm đồ án",
            ],
            [
                'title' => 'Trí tuệ nhân tạo tạo sinh trong giáo dục đại học',
                'speaker' => 'TS. Lê Thu Hà',
                'speaker_bio' => 'Giảng viên cao cấp chuyên ngành Trí tuệ nhân tạo & Xử lý ngôn ngữ tự nhiên.',
                'category_idx' => 1,
                'location' => 'Hội trường A',
                'meeting_url' => null,
                'days' => 5,
                'capacity' => 120,
                'training_points' => 5,
                'target_cohort' => null,
                'requires_approval' => false,
                'agenda' => "14:00 - 14:30: Xu hướng ứng dụng AI tạo sinh trong học tập\n14:30 - 15:30: Sử dụng AI có trách nhiệm và kiểm chứng mã nguồn\n15:30 - 16:00: Thảo luận mở cùng sinh viên",
            ],
            [
                'title' => 'Workshop thực hành: Bảo mật ứng dụng Web OWASP Top 10',
                'speaker' => 'ThS. Võ Thanh Tùng',
                'speaker_bio' => 'Kỹ sư An toàn thông tin, chứng chỉ CEH & OSCP.',
                'category_idx' => 4,
                'location' => 'Phòng Lab 3',
                'meeting_url' => null,
                'days' => 8,
                'capacity' => 3,
                'training_points' => 5,
                'target_cohort' => null,
                'requires_approval' => false,
                'agenda' => "14:00 - 14:30: Tổng quan lỗ hổng SQLi, XSS, CSRF\n14:30 - 15:30: Thực hành phòng chống trên ứng dụng Laravel\n15:30 - 16:00: Mini-CTF và trao quà",
            ],
            [
                'title' => 'Hướng dẫn viết bài báo khoa học & báo cáo đồ án khóa 2024',
                'speaker' => 'PGS.TS. Nguyễn Văn Sơn',
                'speaker_bio' => 'Trưởng tiểu ban Nghiên cứu khoa học sinh viên Khoa CNTT.',
                'category_idx' => 3,
                'location' => 'Hội trường C7',
                'meeting_url' => null,
                'days' => 12,
                'capacity' => 100,
                'training_points' => 4,
                'target_cohort' => '110124',
                'requires_approval' => true,
                'agenda' => "14:00 - 14:30: Cấu trúc chuẩn của một báo cáo đồ án cơ sở ngành\n14:30 - 15:30: Cách thiết kế sơ đồ Use Case, ERD và kịch bản kiểm thử\n15:30 - 16:00: Góp ý trực tiếp đề cương sinh viên",
            ],
            [
                'title' => 'Từ ý tưởng đến startup: kinh nghiệm của sinh viên công nghệ',
                'speaker' => 'Anh Phạm Quốc Bảo',
                'speaker_bio' => 'Đồng sáng lập công ty giải pháp phần mềm giáo dục, cựu sinh viên Khoa CNTT.',
                'category_idx' => 2,
                'location' => 'Phòng B2.105',
                'meeting_url' => null,
                'days' => 15,
                'capacity' => 40,
                'training_points' => 3,
                'target_cohort' => null,
                'requires_approval' => false,
                'agenda' => "14:00 - 14:40: Hành trình gọi vốn và xây dựng sản phẩm MVP\n14:40 - 15:30: Những sai lầm thường gặp khi khởi nghiệp từ ghế nhà trường\n15:30 - 16:00: Giao lưu & kết nối thực tập",
            ],
        ];

        $upcomingSeminars = collect();
        foreach ($upcomingRows as $row) {
            $start = now()->addDays($row['days'])->setTime(14, 0);
            $seminar = Seminar::firstOrCreate(
                ['title' => $row['title']],
                [
                    'category_id' => $cats[$row['category_idx']]->id,
                    'created_by' => $admin->id,
                    'speaker' => $row['speaker'],
                    'speaker_bio' => $row['speaker_bio'],
                    'location' => $row['location'],
                    'meeting_url' => $row['meeting_url'],
                    'description' => "Buổi chia sẻ dành cho sinh viên và giảng viên quan tâm đến chủ đề này.\nNội dung gồm phần trình bày chuyên sâu của diễn giả và thời gian hỏi đáp trực tiếp.",
                    'agenda' => $row['agenda'],
                    'starts_at' => $start,
                    'ends_at' => $start->copy()->addHours(2),
                    'register_until' => $start->copy()->subDay(),
                    'capacity' => $row['capacity'],
                    'training_points' => $row['training_points'],
                    'target_cohort' => $row['target_cohort'],
                    'requires_approval' => $row['requires_approval'],
                    'status' => 'open',
                ]
            );
            $upcomingSeminars->push($seminar);
        }

        // Tạo lượt đăng ký mẫu cho các buổi sắp diễn ra (vé chính thức, hàng chờ, chờ phê duyệt)
        foreach ($students->take(4) as $student) {
            Registration::firstOrCreate(
                ['user_id' => $student->id, 'seminar_id' => $upcomingSeminars[0]->id],
                ['status' => 'registered']
            );
        }

        // Seminar đã đầy chỗ (sức chứa = 3): 3 vé chính thức + 1 người ở danh sách chờ
        foreach ($students->take(3) as $student) {
            Registration::firstOrCreate(
                ['user_id' => $student->id, 'seminar_id' => $upcomingSeminars[2]->id],
                ['status' => 'registered']
            );
        }
        Registration::firstOrCreate(
            ['user_id' => $students[3]->id, 'seminar_id' => $upcomingSeminars[2]->id],
            ['status' => 'waitlist']
        );

        // Seminar yêu cầu phê duyệt (giới hạn khóa 110124): 1 đã duyệt + 1 đang chờ duyệt
        Registration::firstOrCreate(
            ['user_id' => $students[0]->id, 'seminar_id' => $upcomingSeminars[3]->id],
            ['status' => 'registered']
        );
        Registration::firstOrCreate(
            ['user_id' => $students[1]->id, 'seminar_id' => $upcomingSeminars[3]->id],
            ['status' => 'pending']
        );

        // Câu hỏi Q&A mẫu cho buổi seminar sắp diễn ra đầu tiên
        SeminarQuestion::firstOrCreate(
            [
                'seminar_id' => $upcomingSeminars[0]->id,
                'user_id' => $students[1]->id,
                'question' => 'Sinh viên tham dự có cần mang theo laptop cài sẵn Laragon không ạ?',
            ],
            [
                'answer' => 'Khuyến khích các bạn mang laptop đã cài Laragon (PHP 8.3 + MySQL) để thực hành trực tiếp cùng diễn giả.',
                'answered_at' => now()->subHours(2),
                'upvotes' => 5,
            ]
        );

        if (ActivityLog::count() === 0) {
            ActivityLog::create([
                'user_id' => $admin->id,
                'action' => 'system.seed',
                'description' => 'Khởi tạo dữ liệu mẫu hệ thống quản lý seminar học thuật Khoa CNTT',
                'ip_address' => '127.0.0.1',
            ]);
        }
    }
}
