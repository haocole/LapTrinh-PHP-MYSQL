<?php
require_once __DIR__ . '/auth.php';
$pageTitle = $pageTitle ?? 'Bài 02 - Session & Layout';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 680px; margin: 32px auto; padding: 0 16px; }
        nav { display: flex; gap: 16px; padding-bottom: 12px; border-bottom: 1px solid #ddd; margin-bottom: 24px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input { width: 100%; padding: 8px 10px; box-sizing: border-box; }
        .error { color: #c62828; margin-bottom: 12px; }
        .card { background: #f8f9fa; border: 1px solid #e2e6ea; padding: 16px; border-radius: 6px; }
        .inline-form { display: inline; margin: 0; }
        .link-button { background: none; border: none; padding: 0; color: #0645ad; text-decoration: underline; font: inherit; cursor: pointer; }
        footer { margin-top: 36px; padding-top: 12px; border-top: 1px solid #eee; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php">Trang chủ</a>
        <?php if (isLoggedIn()): ?>
            <a href="dashboard.php">Dashboard</a>
            <form method="POST" action="logout.php" class="inline-form">
                <?= csrfField() ?>
                <button type="submit" class="link-button">Đăng xuất (<?= e($_SESSION['user']['username']) ?>)</button>
            </form>
        <?php else: ?>
            <a href="login.php">Đăng nhập</a>
        <?php endif; ?>
    </nav>
