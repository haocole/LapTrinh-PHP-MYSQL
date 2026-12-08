<?php
require_once __DIR__ . '/config/database.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$stmt = $pdo->query('SELECT id, title, description, status, created_at FROM tasks ORDER BY id DESC');
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager - Kết nối MySQL với PDO</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 760px; margin: 32px auto; padding: 0 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: top; }
        th { background: #f4f6f8; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .pending { background: #fff3cd; color: #856404; }
        .completed { background: #d4edda; color: #155724; }
    </style>
</head>
<body>
    <h2>Danh sách công việc (MySQL + PDO)</h2>

    <?php if (empty($tasks)): ?>
        <p>Chưa có công việc nào trong cơ sở dữ liệu.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tiêu đề</th>
                    <th>Mô tả</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= (int) $task['id'] ?></td>
                        <td><?= e($task['title']) ?></td>
                        <td><?= e($task['description'] ?? '') ?></td>
                        <td>
                            <span class="badge <?= e($task['status']) ?>">
                                <?= e($task['status']) ?>
                            </span>
                        </td>
                        <td><?= e($task['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>