<?php
require_once __DIR__ . '/includes/auth.php';

// Chỉ đăng xuất qua POST có token CSRF hợp lệ. Nếu dùng link GET, trang web
// khác có thể nhúng <img src=".../logout.php"> để đăng xuất người dùng.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isValidCsrf()) {
    header('Location: index.php');
    exit;
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'],
    ]);
}

session_destroy();
header('Location: login.php');
exit;
