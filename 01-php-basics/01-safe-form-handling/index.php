<?php
// 0. Khởi động session (cần cho token CSRF và thông báo sau khi chuyển hướng)
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

const FULL_NAME_MAX_LENGTH = 100;
const EMAIL_MAX_LENGTH = 254; // Độ dài tối đa của địa chỉ email theo RFC 5321

// Hàm hỗ trợ escape chuỗi chống XSS trước khi in ra HTML
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Lấy giá trị chuỗi từ $_POST; trả về '' nếu thiếu hoặc là mảng (vd: full_name[]=x)
function postString(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 1. Khai báo biến lưu dữ liệu và mảng chứa lỗi
$fullName = '';
$email = '';
$errors = [];

// Dữ liệu gửi thành công được lưu trong session ở request trước (mẫu Post/Redirect/Get)
$submittedData = $_SESSION['submitted_data'] ?? null;
unset($_SESSION['submitted_data']);

// 2. Chỉ xử lý khi form được gửi bằng phương thức POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu và cắt khoảng trắng thừa 2 đầu
    $fullName = trim(postString('full_name'));
    $email = trim(postString('email'));

    // Kiểm tra token CSRF để chắc chắn form được gửi từ chính trang này
    if (!hash_equals($_SESSION['csrf_token'], postString('csrf_token'))) {
        $errors['form'] = 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang và thử lại.';
    }

    // 3. Validate dữ liệu phía Server (không bao giờ chỉ tin tưởng HTML/JS)
    if ($fullName === '') {
        $errors['full_name'] = 'Vui lòng nhập họ và tên.';
    } elseif (mb_strlen($fullName) < 2) {
        $errors['full_name'] = 'Họ và tên phải có ít nhất 2 ký tự.';
    } elseif (mb_strlen($fullName) > FULL_NAME_MAX_LENGTH) {
        $errors['full_name'] = 'Họ và tên không được vượt quá ' . FULL_NAME_MAX_LENGTH . ' ký tự.';
    }

    if ($email === '') {
        $errors['email'] = 'Vui lòng nhập email.';
    } elseif (strlen($email) > EMAIL_MAX_LENGTH) {
        $errors['email'] = 'Email không được vượt quá ' . EMAIL_MAX_LENGTH . ' ký tự.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Định dạng email không hợp lệ.';
    }

    // 4. Nếu không có lỗi thì lưu kết quả vào session rồi chuyển hướng.
    // Chuyển hướng (303) giúp F5 không gửi lại form lần nữa.
    if (empty($errors)) {
        $_SESSION['submitted_data'] = [
            'full_name' => $fullName,
            'email' => $email,
        ];
        header('Location: index.php', true, 303);
        exit;
    }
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

    <?php if (isset($errors['form'])): ?>
        <div class="error"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

        <div class="form-group">
            <label for="full_name">Họ và tên</label>
            <input type="text" id="full_name" name="full_name" maxlength="<?= FULL_NAME_MAX_LENGTH ?>" value="<?= e($fullName) ?>">
            <?php if (isset($errors['full_name'])): ?>
                <div class="error"><?= e($errors['full_name']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <!-- Cố ý dùng type="text" để thấy rõ phần validate phía Server -->
            <input type="text" id="email" name="email" maxlength="<?= EMAIL_MAX_LENGTH ?>" value="<?= e($email) ?>">
            <?php if (isset($errors['email'])): ?>
                <div class="error"><?= e($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Gửi thông tin</button>
    </form>
</body>
</html>
