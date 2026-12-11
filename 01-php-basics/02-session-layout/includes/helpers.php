<?php
// Hàm escape chuỗi chống XSS trước khi in ra HTML
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Lấy một giá trị chuỗi từ $_POST. Trả về '' nếu thiếu hoặc không phải chuỗi
// (ví dụ kẻ tấn công gửi username[]=x để làm trim() ném TypeError).
function postString(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

// Token CSRF lưu trong session, sinh một lần cho mỗi phiên đăng nhập
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function isValidCsrf(): bool
{
    $token = postString('csrf_token');
    return $token !== '' && hash_equals(csrfToken(), $token);
}
