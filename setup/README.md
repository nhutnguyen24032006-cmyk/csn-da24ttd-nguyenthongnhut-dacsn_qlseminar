# Hướng dẫn cài đặt SeminarHub

## Sơ đồ triển khai hệ thống

```mermaid
flowchart LR
    Client["Trình duyệt người dùng<br/>(Sinh viên / CTV / BTC / Admin)"]
    Web["Web Server<br/>(Laragon Apache/Nginx hoặc php artisan serve)"]
    App["Ứng dụng Laravel 13<br/>(Routes, Middleware 4 vai trò,<br/>Controllers, Blade + Vite)"]
    Worker["Queue Worker &amp; Scheduler<br/>(queue:work / seminars:send-reminders)"]
    DB[("MySQL 8<br/>quan_ly_seminar")]
    Storage[("Lưu trữ tệp công khai<br/>storage/app/public ↔ public/storage")]

    Client -->|"HTTP/HTTPS"| Web
    Web --> App
    App --> DB
    App --> Storage
    Worker --> DB
    App -.->|"Gửi mail bất đồng bộ"| Worker
```

## Yêu cầu

- PHP 8.3 trở lên
- Composer
- Node.js và npm
- MySQL 8 (có thể dùng Laragon)

## Cài đặt

Mở PowerShell tại thư mục repository và chạy:

```powershell
Set-Location src/quan-ly-seminar
composer install
npm ci
npm run build
Copy-Item .env.example .env
php artisan key:generate
php artisan storage:link
```

## Khởi tạo cơ sở dữ liệu

Tạo database rỗng trong MySQL:

```sql
CREATE DATABASE quan_ly_seminar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Điền thông tin kết nối database trong `src/quan-ly-seminar/.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quan_ly_seminar
DB_USERNAME=root
DB_PASSWORD=
```

Có thể khởi tạo bảng và dữ liệu mẫu bằng **một trong hai cách**:

- **Cách 1 (khuyên dùng) — Chạy Migrations & Seeder:**
  ```powershell
  php artisan migrate --seed
  ```
- **Cách 2 — Nhập bản sao lưu SQL mẫu đính kèm:**
  ```powershell
  mysql -h 127.0.0.1 -u root quan_ly_seminar < ..\..\setup\quan_ly_seminar.sql
  ```

## Chạy ứng dụng

```powershell
php artisan serve
```

Mở `http://localhost:8000`. Tài khoản mẫu được liệt kê trong [README.md](../README.md) ở thư mục gốc. Nếu bật hàng đợi email (`QUEUE_CONNECTION=database`), mở terminal thứ hai trong `src/quan-ly-seminar` và chạy:

```powershell
php artisan queue:work
```

## Chạy kiểm thử tự động

```powershell
Set-Location src/quan-ly-seminar
php artisan test
```
