# SeminarHub — Website Quản Lý và Đăng Ký Seminar Học Thuật

- **Đơn vị:** Trường Kỹ thuật và Công nghệ · Khoa Công nghệ thông tin (Đại học Trà Vinh)
- **Sinh viên thực hiện:** Nguyễn Thống Nhứt (MSSV: `110124142` · Lớp: `DA24TTD`)
- **Email liên hệ:** `110124142@st.tvu.edu.vn`
- **Số điện thoại:** `0387878331`
- **Giảng viên hướng dẫn:** TS. Nguyễn Nhứt Lam

---

## 1. Công nghệ sử dụng

- **Backend:** PHP 8.3+, Laravel 13 (`Model::preventLazyLoading`, `SeminarResource`, `ShouldQueue`, giới hạn tần suất `throttle`)
- **Cơ sở dữ liệu:** MySQL 8 (Laragon) — 8 bảng nghiệp vụ chính kèm chỉ mục tối ưu; kiểm thử tự động PHPUnit chạy trên SQLite `:memory:`
- **Frontend:** Blade Template, Bootstrap 5.3, Bootstrap Icons, giao diện kính mờ Liquid Glass (hỗ trợ Sáng / Tối) tách 3 mô-đun CSS (`public/css/theme/base.css`, `layout.css`, `components.css`) cùng 4 tệp JS (`public/js/*.js`), `QRCode.js` & `html5-qrcode`

---

## 2. Chức năng chính

### Phân hệ Người dùng (Sinh viên / Giảng viên)
- Màn hình chào mừng toàn màn hình cho khách chưa đăng nhập tại `/`, trang lịch hội thảo công khai tại `/seminars` (cả khách và thành viên đều tra cứu được) và không gian tìm kiếm/tiêu điểm trực tiếp khi đã đăng nhập.
- Xem danh sách seminar học thuật, tìm kiếm theo từ khóa / diễn giả / địa điểm, lọc theo chủ đề & trạng thái, sắp xếp theo lịch / phổ biến / mới nhất.
- Xem chi tiết buổi seminar: lịch trình (agenda), giới thiệu diễn giả, đồng hồ đếm ngược, cảnh báo trùng khung giờ với seminar đã đăng ký, tài liệu đính kèm, link họp trực tuyến, tải lịch `.ics`.
- Đăng ký / hủy đăng ký tham dự trực tuyến (hỗ trợ kiểm tra đối tượng theo mã khóa/lớp `target_cohort`, phê duyệt đăng ký `requires_approval`, và danh sách chờ `waitlist` tự động đôn lên khi có chỗ trống).
- Quản lý **Seminar của tôi**: vé QR điện tử, theo dõi trạng thái điểm danh, tổng hợp điểm rèn luyện tích lũy, tải / in Giấy chứng nhận tham dự PDF và xuất Bảng kê minh chứng ĐRL khổ A4 (`/my-seminars/transcript`).
- Cổng tra cứu xác thực mã chứng nhận công khai (`/verify-certificate`).
- Gửi câu hỏi Q&A (bình chọn upvote lưu bền vững trong CSDL), gửi đánh giá sao và góp ý sau khi đã điểm danh.
- Quản lý tài khoản: đăng ký, đăng nhập, quên/đặt lại mật khẩu, cập nhật hồ sơ cá nhân & đổi mật khẩu.

### Phân hệ Quản trị (Admin), Ban tổ chức (Organizer) & CTV Điểm danh (Staff)
- **Quản trị viên hệ thống (`admin`):** toàn quyền giám sát hệ thống, quản lý chủ đề (`categories`), quản lý tài khoản người dùng & phân quyền (`admin` / `organizer` / `staff` / `user`), khóa/mở khóa tài khoản, xem nhật ký hoạt động (`activity_logs`).
- **Ban tổ chức (`organizer`):** tạo mới, chỉnh sửa, nhân bản độc lập tệp đính kèm, đổi trạng thái (`draft` / `open` / `cancelled`), xóa seminar; duyệt đăng ký (đơn lẻ / hàng loạt), thêm thủ công, tải CSV mẫu, import CSV theo lô trong transaction, gửi email hàng loạt (`ShouldQueue`); xem **Thống kê & Báo cáo** và xuất 2 file CSV tổng hợp (UTF-8 BOM).
- **CTV Điểm danh (`staff`):** vận hành điểm danh hiện trường — phân trang danh sách người tham dự (25 người/trang), quét mã QR bằng camera, nhập nhanh MSSV/Email, điểm danh vào (`check-in`), giờ ra (`check-out`), hoàn tác, in bảng điểm danh giấy, xuất CSV từng buổi và phản hồi Q&A.
- **Tiện ích mở rộng:** lệnh gửi email nhắc lịch tự động trước 24 giờ (`php artisan seminars:send-reminders`), Public REST API chuẩn hóa qua `SeminarResource` (`/api/v1/seminars`) và lớp bảo vệ `throttle` trên các tuyến xác thực, API, Q&A.

---

## 3. Cấu trúc Cơ sở dữ liệu (8 bảng nghiệp vụ chính)

- `users`: tài khoản người dùng (`role`: `admin` / `organizer` / `staff` / `user`, `student_code`, `phone`, `is_active`)
- `categories`: danh mục chủ đề seminar
- `seminars`: thông tin buổi seminar (thời gian, địa điểm, sức chứa, `training_points`, `target_cohort`, `requires_approval`, banner, tài liệu, lịch trình)
- `registrations`: lượt đăng ký & điểm danh (`status`: `registered` / `attended` / `waitlist` / `pending`, `checked_in_at`, `checked_out_at`, `reminder_sent_at`)
- `feedbacks`: đánh giá sao (1–5) và nhận xét của người đã điểm danh
- `seminar_questions`: câu hỏi Q&A, lượt bình chọn (`upvotes`) và phản hồi từ ban tổ chức
- `seminar_question_upvotes`: lưu bền vững từng lượt bình chọn Q&A (ràng buộc duy nhất `seminar_question_id + user_id`)
- `activity_logs`: nhật ký thao tác quản trị hệ thống

Các cột lọc/sắp xếp trọng tâm trên `seminars`, `registrations`, `users` và `activity_logs` đều đã được đánh chỉ mục (`index`).

---

## 4. Hướng dẫn cài đặt và chạy dự án (Laragon + MySQL)

1. **Khởi động MySQL** trong Laragon (mặc định `127.0.0.1:3306`, user `root`, mật khẩu rỗng) và tạo cơ sở dữ liệu `quan_ly_seminar`:
   ```sql
   CREATE DATABASE quan_ly_seminar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Cài đặt thư viện & tạo file cấu hình:**
   ```bash
   composer install
   npm install && npm run build
   cp .env.example .env
   php artisan key:generate
   php artisan storage:link
   ```

3. **Cấu hình kết nối MySQL trong `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=quan_ly_seminar
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Chạy migration và dữ liệu mẫu:**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Khởi chạy máy chủ phát triển & hàng đợi email (nếu cấu hình `QUEUE_CONNECTION=database`):**
   ```bash
   php artisan serve
   php artisan queue:work
   ```
   Truy cập ứng dụng tại `http://localhost:8000`.

---

## 5. Tài khoản mẫu sau khi seed

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị viên hệ thống (`admin`) | `admin@seminar.test` | `123456` |
| Ban tổ chức (`organizer`) | `btc@seminar.test` | `123456` |
| Cộng tác viên điểm danh (`staff`) | `staff@seminar.test` | `123456` |
| Sinh viên (`user`) | `sinhvien@seminar.test` | `123456` |
| Sinh viên (`user`) | `110124142@st.tvu.edu.vn` | `123456` |

---

## 6. Kiểm thử tự động

```bash
php artisan test
```
Bộ kiểm thử hiện gồm **57 ca kiểm thử PHPUnit (407 assertions)** bao phủ xác thực, phân quyền 4 vai trò, hàng chờ, điểm danh QR, Q&A bền vững, chứng nhận, REST API, thống kê và kiểm soát chống N+1 (`preventLazyLoading`).
