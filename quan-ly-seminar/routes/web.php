<?php

/*
|--------------------------------------------------------------------------
| Tệp điều phối Route trung tâm của ứng dụng
|--------------------------------------------------------------------------
| Nạp toàn bộ 4 nhóm route theo đúng từng phân hệ chức năng để dễ bảo trì:
| 1. auth.php     -> Đăng nhập, đăng ký, khôi phục mật khẩu, hồ sơ cá nhân
| 2. seminars.php -> Trang chủ công khai, chi tiết, đăng ký & hoạt động SV
| 3. admin.php    -> Khu vực Ban tổ chức (Admin) và CTV điểm danh (Staff)
| 4. api.php      -> API công khai trả JSON danh sách / chi tiết seminar
*/

require __DIR__.'/auth.php';
require __DIR__.'/seminars.php';
require __DIR__.'/admin.php';
require __DIR__.'/api.php';
