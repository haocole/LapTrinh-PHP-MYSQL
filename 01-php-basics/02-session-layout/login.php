<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$demoUsername = 'cole';
// Hash của mật khẩu '123456', tạo sẵn một lần bằng password_hash().
// Không gọi password_hash() mỗi request vì bcrypt cố ý chạy chậm.
$demoPasswordHash = '$2y$10$5gcpS.3n5s7lRMrdALev4uzm3lT77CDYZDYPR5Hpf27nEZaEeX./2';

// Giới hạn số lần đăng nhập sai. Bản demo lưu trong session nên xóa cookie là
// bỏ qua được; ứng dụng thật cần lưu theo IP/tài khoản trong CSDL hoặc cache.
const MAX_LOGIN_ATTEMPTS = 5;
const LOCKOUT_SECONDS = 60;

$username = '';
$error = '';

$lockedUntil = $_SESSION['login_locked_until'] ?? 0;
$isLocked = $lockedUntil > time();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(postString('username'));
    $password = postString('password');

    if (!isValidCsrf()) {
        $error = 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang và thử lại.';
    } elseif ($isLocked) {
        $error = 'Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau ' . ($lockedUntil - time()) . ' giây.';
    } elseif ($username === '' || $password === '') {
        $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
    } else {
        // Luôn chạy password_verify kể cả khi sai username, để thời gian phản hồi
        // không tiết lộ username nào tồn tại.
        $passwordOk = password_verify($password, $demoPasswordHash);
        $usernameOk = hash_equals($demoUsername, $username);

        if ($usernameOk && $passwordOk) {
            session_regenerate_id(true);
            unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);
            $_SESSION['user'] = [
                'username' => $demoUsername,
                'role' => 'student',
                'logged_in_at' => date('Y-m-d H:i:s'),
            ];
            header('Location: dashboard.php');
            exit;
        }

        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
        if ($_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS) {
            $_SESSION['login_locked_until'] = time() + LOCKOUT_SECONDS;
            $_SESSION['login_attempts'] = 0;
        }
        $error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
    }
}

$pageTitle = 'Đăng nhập';
require_once __DIR__ . '/includes/header.php';
?>

<h2>Đăng nhập</h2>

<?php if ($error !== ''): ?>
    <div class="error"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST" action="">
    <?= csrfField() ?>
    <div class="form-group">
        <label for="username">Tên đăng nhập</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>">
    </div>
    <div class="form-group">
        <label for="password">Mật khẩu</label>
        <input type="password" id="password" name="password">
    </div>
    <button type="submit">Đăng nhập</button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
