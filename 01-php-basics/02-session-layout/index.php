<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Trang chủ';
require_once __DIR__ . '/includes/header.php';
?>

<h2>Trang chủ</h2>
<?php if (isLoggedIn()): ?>
    <p>Chào <strong><?= e($_SESSION['user']['username']) ?></strong>, bạn đang đăng nhập.</p>
<?php else: ?>
    <p>Bạn chưa đăng nhập. Hãy vào mục <strong>Đăng nhập</strong> (tài khoản mẫu: <code>cole</code> / <code>123456</code>).</p>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
