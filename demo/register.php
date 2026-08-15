<?php
require_once __DIR__ . '/../init.php';

// Simple registration for demo — in production add validation & rules
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!verify_csrf($token)) {
    echo "CSRF failed. Try again.";
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$roles = trim($_POST['roles'] ?? 'user');

if ($username === '' || $password === '') {
    echo "Missing username/password";
    exit;
}

// check exists
$stmt = prepareAndExecute($pdo, 'SELECT id FROM users WHERE username = :username LIMIT 1', [':username' => $username]);
if ($stmt->fetch()) {
    echo "User already exists. Choose another username.";
    exit;
}

// password hash (argon2id if available, fallback to bcrypt)
if (defined('PASSWORD_ARGON2ID')) {
    $hash = password_hash($password, PASSWORD_ARGON2ID);
} else {
    $hash = password_hash($password, PASSWORD_BCRYPT);
}

prepareAndExecute($pdo, 'INSERT INTO users (username, password_hash, roles) VALUES (:u, :ph, :r)', [
    ':u' => $username,
    ':ph' => $hash,
    ':r' => $roles
]);

echo "Registered successfully. <a href='index.php'>Login</a>";
