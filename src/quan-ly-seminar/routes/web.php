<?php

/*
|--------------------------------------------------------------------------
| Tệp điều phối Route trung tâm của ứng dụng
|--------------------------------------------------------------------------
| Nạp 3 nhóm route web theo đúng từng phân hệ chức năng để dễ bảo trì:
| 1. auth.php     -> Đăng nhập, đăng ký, khôi phục mật khẩu, hồ sơ cá nhân
| 2. seminars.php -> Trang chủ công khai, chi tiết, đăng ký & hoạt động SV
| 3. admin.php    -> Khu vực Ban tổ chức (Admin) và CTV điểm danh (Staff)
| (Nhóm API stateless `routes/api.php` được đăng ký riêng tại bootstrap/app.php)
*/

require __DIR__.'/auth.php';
require __DIR__.'/seminars.php';
require __DIR__.'/admin.php';
