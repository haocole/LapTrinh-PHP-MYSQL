<?php
// Sao chép file này thành config/database.php rồi sửa thông tin kết nối.
// config/database.php đã nằm trong .gitignore, không commit mật khẩu thật.

$host = '127.0.0.1';
$dbname = 'task_manager_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // Lỗi SQL ném PDOException
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // fetch() trả về mảng theo tên cột
    PDO::ATTR_EMULATE_PREPARES => false,               // Dùng prepared statement thật của MySQL
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $ex) {
    // Ghi chi tiết vào log, không in ra trình duyệt (có thể lộ thông tin máy chủ)
    error_log('Database connection failed: ' . $ex->getMessage());
    http_response_code(500);
    exit('Không thể kết nối cơ sở dữ liệu. Vui lòng thử lại sau.');
}
