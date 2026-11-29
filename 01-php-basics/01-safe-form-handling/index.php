<?php
// 1. Khai báo biến lưu dữ liệu và mảng chứa lỗi
$fullName = '';
$email = '';
$errors = [];
$submittedData = null;

// 2. Chỉ xử lý khi form được gửi bằng phương thức POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu và cắt khoảng trắng thừa 2 đầu
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // 3. Validate dữ liệu phía Server (không bao giờ chỉ tin tưởng HTML/JS)
    if ($fullName === '') {
        $errors['full_name'] = 'Vui lòng nhập họ và tên.';
    } elseif (mb_strlen($fullName) < 2) {
        $errors['full_name'] = 'Họ và tên phải có ít nhất 2 ký tự.';
    }

    if ($email === '') {
        $errors['email'] = 'Vui lòng nhập email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Định dạng email không hợp lệ.';
    }

    // 4. Nếu không có lỗi thì lưu kết quả để hiển thị
    if (empty($errors)) {
        $submittedData = [
            'full_name' => $fullName,
            'email' => $email,
        ];
        // Reset form sau khi gửi thành công
        $fullName = '';
        $email = '';
    }
}

// Hàm hỗ trợ escape chuỗi chống XSS trước khi in ra HTML
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 01 - Xử lý Form an toàn với PHP</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 480px; margin: 40px auto; padding: 0 16px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input { width: 100%; padding: 8px 10px; box-sizing: border-box; }
        .error { color: #c62828; font-size: 14px; margin-top: 4px; }
        .success { background: #e8f5e9; border: 1px solid #4caf50; padding: 12px; margin-bottom: 16px; }
        button { padding: 10px 16px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Đăng ký thông tin thực tập</h2>

    <?php if ($submittedData !== null): ?>
        <div class="success">
            <strong>Gửi thành công!</strong><br>
            Họ tên: <?= e($submittedData['full_name']) ?><br>
            Email: <?= e($submittedData['email']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="full_name">Họ và tên</label>
            <input type="text" id="full_name" name="full_name" value="<?= e($fullName) ?>">
            <?php if (isset($errors['full_name'])): ?>
                <div class="error"><?= e($errors['full_name']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?= e($email) ?>">
            <?php if (isset($errors['email'])): ?>
                <div class="error"><?= e($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Gửi thông tin</button>
    </form>
</body>
</html>