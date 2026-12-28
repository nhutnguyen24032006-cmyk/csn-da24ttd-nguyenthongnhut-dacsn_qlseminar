# Hướng dẫn cài đặt SeminarHub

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

Tạo bảng và dữ liệu mẫu bằng migrations và seeder:

```powershell
php artisan migrate --seed
```

Chạy ứng dụng:

```powershell
php artisan serve
```

Mở `http://localhost:8000`. Tài khoản demo được liệt kê trong README ở thư mục gốc. Nếu bật hàng đợi email database, mở terminal thứ hai trong `src/quan-ly-seminar` và chạy `php artisan queue:work`.

## Database

Repository hiện không kèm file dump `.sql`. Cấu trúc database và dữ liệu mẫu được tạo từ các migration và seeder trong `src/quan-ly-seminar/database/`.
