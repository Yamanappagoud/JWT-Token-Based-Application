<?php
require_once __DIR__ . '/../init.php';

// Expect POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// CSRF check for form
$token = $_POST['csrf_token'] ?? '';
if (!verify_csrf($token)) {
    echo "CSRF token invalid.";
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo "Missing username/password.";
    exit;
}

$stmt = prepareAndExecute($pdo, 'SELECT id, password_hash, roles FROM users WHERE username = :username LIMIT 1', [':username' => $username]);
$user = $stmt->fetch();
if (!$user || !password_verify($password, $user['password_hash'])) {
    // Log failed login
    logEvent($pdo, $user ? $user['id'] : null, 'failed_login', "Failed login for username: $username");
    echo "Invalid credentials.";
    exit;
}

// Success: generate JWT + refresh token
$roles = array_map('trim', explode(',', $user['roles']));
$jwt = generate_jwt((int)$user['id'], $roles);
$refresh = create_refresh_token($pdo, (int)$user['id']);

// set auth token cookie (note: in production you may prefer to return it to SPA instead)
setSecureCookie('auth_token', $jwt, ['expires' => time() + JWT_TTL]);
setSecureCookie('refresh_token', $refresh, ['expires' => time() + REFRESH_TTL, 'httponly' => true]);

// regenerate session id
regenerateSession();

// log
logEvent($pdo, (int)$user['id'], 'login', 'User logged in and JWT issued');
incrementMetric('total_logins');

echo "<p>Login successful. <a href='dashboard.php'>Go to dashboard</a></p>";
