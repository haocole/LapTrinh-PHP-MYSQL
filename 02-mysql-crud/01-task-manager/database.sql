CREATE DATABASE IF NOT EXISTS task_manager_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE task_manager_db;

CREATE TABLE IF NOT EXISTS tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NULL,
    status ENUM('pending', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO tasks (title, description, status) VALUES
('Học kết nối PDO với MySQL', 'Viết file config/database.php và kiểm tra ngoại lệ', 'completed'),
('Làm chức năng thêm/sửa/xóa task', 'Dùng prepared statements để chống SQL Injection', 'pending');