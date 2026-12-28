# SeminarHub — Website Quản lý và Đăng ký Seminar Học thuật

## Thông tin đồ án

- **Đơn vị:** Trường Kỹ thuật và Công nghệ, Khoa Công nghệ thông tin, Đại học Trà Vinh
- **Sinh viên:** Nguyễn Thống Nhứt
- **MSSV:** 110124142
- **Lớp:** DA24TTD
- **Email:** 110124142@st.tvu.edu.vn
- **Điện thoại:** 0387878331
- **Giảng viên hướng dẫn:** TS. Nguyễn Nhứt Lam

SeminarHub hỗ trợ tra cứu, đăng ký và quản lý seminar học thuật; quản lý đăng ký, điểm danh QR, chứng nhận, phản hồi và các vai trò quản trị.

## Công nghệ

- PHP 8.3+, Laravel 13
- MySQL 8
- Blade, Vite, Bootstrap 5.3
- PHPUnit

## Cài đặt

Hướng dẫn cài đặt đầy đủ nằm trong [setup/README.md](setup/README.md). Mã nguồn Laravel nằm ở [src/quan-ly-seminar](src/quan-ly-seminar/), còn `src/index.php` là tệp Laragon ban đầu.

## Tài liệu đồ án

- [Báo cáo PDF](thesis/pdf/Bao_Cao_Do_An_CSN_Nguyen_Thong_Nhut_110124142_Final.pdf)
- [Slide bảo vệ](thesis/abs/Bao_Cao_Do_An_CSN_SeminarHub_Nguyen_Thong_Nhut_110124142.pptx)
- [Slide báo cáo tiến độ](progress-report/)
- [Slide dạng web](thesis/html/web-slides/)
- [Tài liệu tham khảo và logo](thesis/refs/)

## Tài khoản thử nghiệm

Các tài khoản được tạo bằng seeder, mật khẩu mẫu `123456`:

| Vai trò | Email |
| --- | --- |
| Quản trị viên | `admin@seminar.test` |
| Ban tổ chức | `btc@seminar.test` |
| Cộng tác viên điểm danh | `staff@seminar.test` |
| Sinh viên | `sinhvien@seminar.test` |

Chỉ dùng tài khoản mẫu trong môi trường đồ án cục bộ.
