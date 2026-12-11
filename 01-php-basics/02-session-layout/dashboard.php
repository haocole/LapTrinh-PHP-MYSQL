<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$user = $_SESSION['user'];
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<h2>Khu vực dành cho người đã đăng nhập</h2>
<div class="card">
    <p><strong>Tài khoản:</strong> <?= e($user['username']) ?></p>
    <p><strong>Vai trò:</strong> <?= e($user['role']) ?></p>
    <p><strong>Thời điểm đăng nhập:</strong> <?= e($user['logged_in_at']) ?></p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
