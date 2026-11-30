<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$demoUsername = 'cole';
$demoPasswordHash = password_hash('123456', PASSWORD_DEFAULT);

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
    } elseif ($username !== $demoUsername || !password_verify($password, $demoPasswordHash)) {
        $error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'username' => $demoUsername,
            'role' => 'student',
            'logged_in_at' => date('Y-m-d H:i:s'),
        ];
        header('Location: dashboard.php');
        exit;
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