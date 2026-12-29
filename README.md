# SeminarHub — Website Quản lý và Đăng ký Seminar Học thuật

## Thông tin đồ án

- **Đơn vị:** Trường Kỹ thuật và Công nghệ, Khoa Công nghệ thông tin, Đại học Trà Vinh
- **Sinh viên:** Nguyễn Thống Nhứt
- **MSSV:** 110124142
- **Lớp:** DA24TTD
- **Email:** 110124142@st.tvu.edu.vn
- **Điện thoại:** 0387878331
- **Giảng viên hướng dẫn:** TS. Nguyễn Nhứt Lam

SeminarHub hỗ trợ tra cứu, đăng ký và quản lý seminar học thuật; quản lý đăng ký, hàng chờ tự động, điểm danh QR, chứng nhận PDF có tra cứu xác thực, phản hồi, hỏi đáp Q&A và phân quyền quản trị 4 vai trò.

## Chức năng chính

- **Phân hệ Người dùng (Sinh viên / Khách):** xem lịch hội thảo công khai, tìm kiếm/lọc theo chủ đề & trạng thái, xem chi tiết (lịch trình, diễn giả, đếm ngược, cảnh báo trùng lịch, tải lịch `.ics`), đăng ký/hủy tham dự (hỗ trợ lọc đối tượng `target_cohort`, duyệt thủ công `requires_approval`, hàng chờ FIFO `waitlist`), quản lý vé QR & điểm rèn luyện tại **Seminar của tôi**, tải/in Giấy chứng nhận PDF, xuất Bảng kê minh chứng ĐRL khổ A4, tra cứu xác thực mã `CERT` công khai, gửi câu hỏi Q&A (upvote lưu CSDL) và đánh giá sao sau điểm danh.
- **Phân hệ Quản trị & Vận hành (3 vai trò nội bộ):**
  - **Quản trị viên (`admin`):** quản lý chủ đề, người dùng & phân quyền 4 vai trò, khóa/mở khóa tài khoản, nhật ký hoạt động (`activity_logs`) và toàn quyền giám sát seminar.
  - **Ban tổ chức (`organizer`):** tạo/sửa/nhân bản/hủy/xóa seminar, duyệt đăng ký (đơn lẻ & hàng loạt), thêm thủ công, tải CSV mẫu & import CSV, gửi email hàng loạt, xem Dashboard thống kê (biểu đồ theo tháng/chủ đề, lọc ngày) và xuất 2 báo cáo CSV tổng hợp (UTF-8 BOM, chống CSV Formula Injection).
  - **CTV điểm danh (`staff`):** quét mã QR bằng camera, nhập nhanh MSSV/Email, check-in/check-out/hoàn tác, in phiếu điểm danh A4, xuất CSV từng buổi và phản hồi Q&A.
- **Tiện ích mở rộng:** lệnh gửi email nhắc lịch 24h (`seminars:send-reminders`) và Public REST API stateless (`/api/v1/seminars`).

## Công nghệ

- PHP 8.3+, Laravel 13
- MySQL 8
- Blade, Vite, Bootstrap 5.3
- PHPUnit (`57 ca kiểm thử`, `407 assertions`)

## Cấu trúc kho lưu trữ

```text
.
├── progress-report/        # Báo cáo tiến độ hằng tuần (Tuần 01 – Tuần 08)
├── setup/                  # Hướng dẫn cài đặt, sơ đồ triển khai và file SQL mẫu
├── src/
│   └── quan-ly-seminar/    # Mã nguồn ứng dụng Laravel 13
├── thesis/
│   ├── abs/                # Slide báo cáo bảo vệ đồ án (.pptx)
│   ├── doc/                # Báo cáo đồ án định dạng Word (.docx)
│   ├── pdf/                # Báo cáo đồ án định dạng PDF (.pdf)
│   └── refs/               # Tài liệu tham khảo và logo
└── README.md               # Giới thiệu tổng quan, liên hệ và hướng dẫn nhanh
```

## Cài đặt và kiểm thử

Hướng dẫn cài đặt chi tiết kèm sơ đồ triển khai nằm trong [setup/README.md](setup/README.md). Mã nguồn Laravel nằm ở [src/quan-ly-seminar](src/quan-ly-seminar/).

```powershell
Set-Location src/quan-ly-seminar
php artisan test
```

## Tài liệu đồ án

- [Báo cáo Word (.docx)](thesis/doc/Bao_Cao_Do_An_CSN_Nguyen_Thong_Nhut_110124142_Final.docx)
- [Báo cáo PDF (.pdf)](thesis/pdf/Bao_Cao_Do_An_CSN_Nguyen_Thong_Nhut_110124142_Final.pdf)
- [Slide bảo vệ (.pptx)](thesis/abs/Bao_Cao_Do_An_CSN_SeminarHub_Nguyen_Thong_Nhut_110124142.pptx)
- [Báo cáo tiến độ tuần](progress-report/)
- [Tài liệu tham khảo và logo](thesis/refs/)

## Tài khoản thử nghiệm

Các tài khoản được tạo bằng seeder, mật khẩu mẫu `123456`:

| Vai trò | Email |
| --- | --- |
| Quản trị viên | `admin@seminar.test` |
| Ban tổ chức | `btc@seminar.test` |
| Cộng tác viên điểm danh | `staff@seminar.test` |
| Sinh viên | `sinhvien@seminar.test` |
| Sinh viên | `110124142@st.tvu.edu.vn` |

Chỉ dùng tài khoản mẫu trong môi trường đồ án cục bộ.
