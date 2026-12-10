<?php
require_once __DIR__ . '/config/database.php';

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

const TITLE_MAX_LENGTH = 150;        // Khớp với cột VARCHAR(150)
const DESCRIPTION_MAX_LENGTH = 1000;
const ALLOWED_STATUSES = ['pending', 'completed'];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Lấy giá trị chuỗi từ $_POST; trả về '' nếu thiếu hoặc là mảng
function postString(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$title = '';
$description = '';
$status = 'pending';
$errors = [];

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Thêm task mới
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim(postString('title'));
    $description = trim(postString('description'));
    $status = postString('status');

    if (!hash_equals($_SESSION['csrf_token'], postString('csrf_token'))) {
        $errors['form'] = 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang và thử lại.';
    }

    if ($title === '') {
        $errors['title'] = 'Vui lòng nhập tiêu đề.';
    } elseif (mb_strlen($title) > TITLE_MAX_LENGTH) {
        $errors['title'] = 'Tiêu đề không được vượt quá ' . TITLE_MAX_LENGTH . ' ký tự.';
    }

    if (mb_strlen($description) > DESCRIPTION_MAX_LENGTH) {
        $errors['description'] = 'Mô tả không được vượt quá ' . DESCRIPTION_MAX_LENGTH . ' ký tự.';
    }

    if (!in_array($status, ALLOWED_STATUSES, true)) {
        $errors['status'] = 'Trạng thái không hợp lệ.';
        $status = 'pending';
    }

    if (empty($errors)) {
        // Prepared statement: dữ liệu người dùng không bao giờ được nối thẳng vào câu SQL
        $insert = $pdo->prepare('INSERT INTO tasks (title, description, status) VALUES (:title, :description, :status)');
        $insert->execute([
            ':title' => $title,
            ':description' => $description === '' ? null : $description,
            ':status' => $status,
        ]);

        $_SESSION['flash'] = 'Đã thêm công việc mới.';
        header('Location: index.php', true, 303); // Post/Redirect/Get: F5 không thêm trùng
        exit;
    }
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
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input, textarea, select { width: 100%; padding: 8px 10px; box-sizing: border-box; font: inherit; }
        .error { color: #c62828; font-size: 14px; margin-top: 4px; }
        .success { background: #e8f5e9; border: 1px solid #4caf50; padding: 12px; margin-bottom: 16px; }
        button { padding: 10px 16px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Thêm công việc</h2>

    <?php if ($flash !== ''): ?>
        <div class="success"><?= e($flash) ?></div>
    <?php endif; ?>

    <?php if (isset($errors['form'])): ?>
        <div class="error"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

        <div class="form-group">
            <label for="title">Tiêu đề</label>
            <input type="text" id="title" name="title" maxlength="<?= TITLE_MAX_LENGTH ?>" value="<?= e($title) ?>">
            <?php if (isset($errors['title'])): ?>
                <div class="error"><?= e($errors['title']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="description">Mô tả</label>
            <textarea id="description" name="description" rows="3" maxlength="<?= DESCRIPTION_MAX_LENGTH ?>"><?= e($description) ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <div class="error"><?= e($errors['description']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="status">Trạng thái</label>
            <select id="status" name="status">
                <?php foreach (ALLOWED_STATUSES as $option): ?>
                    <option value="<?= e($option) ?>" <?= $option === $status ? 'selected' : '' ?>><?= e($option) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['status'])): ?>
                <div class="error"><?= e($errors['status']) ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Thêm công việc</button>
    </form>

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
                        <td><?= e((string) $task['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
