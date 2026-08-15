<?php
// cookie.php - secure cookie and session helpers

/**
 * setSecureCookie wrapper
 *
 * @param string $name
 * @param string $value
 * @param array $options same format as PHP's setcookie options array
 * @return bool
 */
function setSecureCookie(string $name, string $value, array $options = []): bool {
    $defaults = [
        'expires' => time() + 3600,
        'path' => '/',
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Strict'
    ];
    $opts = $options + $defaults;
    return setcookie($name, $value, $opts);
}

/**
 * regenerateSession - regenerate session id to prevent fixation
 */
function regenerateSession(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    session_regenerate_id(true);
}
