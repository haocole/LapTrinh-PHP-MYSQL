<?php
require_once __DIR__ . '/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    // Từ chối session ID do client tự đặt (chống session fixation)
    ini_set('session.use_strict_mode', '1');

    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,  // Chỉ gửi cookie qua HTTPS khi chạy HTTPS
        'httponly' => true,    // JavaScript không đọc được cookie phiên
        'samesite' => 'Lax',   // Hạn chế gửi cookie từ trang web khác
    ]);
    session_start();
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['user']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}
