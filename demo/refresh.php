<?php
require_once __DIR__ . '/../init.php';

// Accept only POST for refresh
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// try to read refresh_token from cookie or POST
$refresh_token = $_COOKIE['refresh_token'] ?? ($_POST['refresh_token'] ?? null);
if (!$refresh_token) {
    send_json(['error' => 'No refresh token'], 400);
}

$new_jwt = refresh_jwt($pdo, $refresh_token);
if (!$new_jwt) {
    send_json(['error' => 'Refresh failed or token expired'], 401);
}

// Optionally rotate refresh token — for demo we keep same refresh token
setSecureCookie('auth_token', $new_jwt, ['expires' => time() + JWT_TTL]);

logEvent($pdo, null, 'token_refresh', 'JWT refreshed via refresh token');
send_json(['token' => $new_jwt]);
