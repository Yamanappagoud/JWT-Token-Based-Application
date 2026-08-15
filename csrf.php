<?php
// csrf.php - CSRF token generation & verification

/**
 * generate_csrf - creates a CSRF token and stores in session + cookie
 *
 * @return string token value
 */
function generate_csrf(): string {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $raw = bin2hex(random_bytes(32));
    $token = hash_hmac('sha256', $raw, SECRET_KEY);
    $_SESSION['csrf_token'] = $token;
    // double submit cookie (httponly true prevents JS from reading — we set httponly => false if using JS)
    setcookie('csrf_token', $token, [
        'expires' => time() + 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Strict',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on'
    ]);
    return $token;
}

/**
 * verify_csrf
 *
 * @param string $token token provided by client
 * @return bool
 */
function verify_csrf(string $token): bool {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}
