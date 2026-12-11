# Lập Trình PHP & MySQL

Repository lưu trữ toàn bộ bài tập thực hành, ví dụ và dự án môn **Lập trình PHP & MySQL**.

## Yêu cầu

- PHP 8.0 trở lên, bật extension `mbstring` và `pdo_mysql`
- MySQL 8.0 / MariaDB 10.4 trở lên (cho các bài trong `02-mysql-crud`)

## Cấu trúc

| Thư mục | Nội dung |
| --- | --- |
| `01-php-basics/01-safe-form-handling` | Xử lý form an toàn: validate phía server, escape XSS, token CSRF, Post/Redirect/Get |
| `01-php-basics/02-session-layout` | Tách layout bằng `require_once`, đăng nhập/đăng xuất bằng `$_SESSION` |
| `02-mysql-crud/01-task-manager` | Kết nối MySQL bằng PDO, hiển thị và thêm công việc bằng prepared statements |

## Chạy các bài PHP cơ bản

```bash
cd 01-php-basics/01-safe-form-handling
php -S localhost:8000
```

Mở <http://localhost:8000>. Làm tương tự với `01-php-basics/02-session-layout`
(tài khoản mẫu: `cole` / `123456`).

## Chạy bài Task Manager

1. Tạo cơ sở dữ liệu và dữ liệu mẫu (chạy lại nhiều lần không bị trùng dữ liệu):

   ```bash
   mysql -u root -p < 02-mysql-crud/01-task-manager/database.sql
   ```

2. Tạo file cấu hình từ file mẫu rồi sửa thông tin kết nối:

   ```bash
   cp 02-mysql-crud/01-task-manager/config/database.example.php 02-mysql-crud/01-task-manager/config/database.php
   ```

   Trên Windows PowerShell dùng `Copy-Item` thay cho `cp`.
   File `config/database.php` đã nằm trong `.gitignore`, không commit mật khẩu thật.

3. Chạy server:

   ```bash
   cd 02-mysql-crud/01-task-manager
   php -S localhost:8000
   ```
