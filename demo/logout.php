<?php
require_once __DIR__ . '/../init.php';

// allow both GET (for clicking link) and POST
$jwt = get_request_bearer_token() ?? ($_COOKIE['auth_token'] ?? null);
$refresh = $_COOKIE['refresh_token'] ?? null;

if ($jwt) {
    revoke_token($pdo, $jwt);
}

if ($refresh) {
    delete_refresh_token($pdo, $refresh);
    // clear cookie
    setcookie('refresh_token', '', time() - 3600, '/', '', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on', true);
}

setcookie('auth_token', '', time() - 3600, '/', '', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on', true);

regenerateSession();
logEvent($pdo, null, 'logout', 'User logged out and tokens revoked');

echo "<p>Logged out successfully. <a href='index.php'>Back to home</a></p>";
