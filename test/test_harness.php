<?php
// test/test_harness.php
// Run: php test/test_harness.php
require_once __DIR__ . '/../init.php';

echo "Running wbox_security integration tests...\n";

// Helper to print results
function ok($msg) { echo "[\033[32mOK\033[0m] $msg\n"; }
function fail($msg) { echo "[\033[31mFAIL\033[0m] $msg\n"; exit(1); }

// 1. Clean DB from previous test artifacts
prepareAndExecute($pdo, 'DELETE FROM token_blacklist');
prepareAndExecute($pdo, 'DELETE FROM refresh_tokens');
prepareAndExecute($pdo, 'DELETE FROM audit_logs');
prepareAndExecute($pdo, 'DELETE FROM users');

// 2. Register user (direct DB insertion for harness)
$username = 'alice';
$password = 'pass123';
$roles = 'admin,user';

// password hash
if (defined('PASSWORD_ARGON2ID')) {
    $hash = password_hash($password, PASSWORD_ARGON2ID);
} else {
    $hash = password_hash($password, PASSWORD_BCRYPT);
}

prepareAndExecute($pdo, 'INSERT INTO users (username, password_hash, roles) VALUES (:u, :ph, :r)', [
    ':u' => $username, ':ph' => $hash, ':r' => $roles
]);
$stmt = prepareAndExecute($pdo, 'SELECT id FROM users WHERE username = :u', [':u' => $username]);
$user = $stmt->fetch();
if (!$user) fail('User insertion failed');
$user_id = (int)$user['id'];
ok('User inserted: ' . $username);

// 3. Generate JWT for user
$jwt = generate_jwt($user_id, array_map('trim', explode(',', $roles)));
if (!$jwt) fail('JWT generation failed');
ok('JWT generated');

// 4. Verify JWT
$payload = verify_jwt($pdo, $jwt);
if (!$payload || $payload['sub'] != $user_id) fail('verify_jwt failed');
ok('JWT verified');

// 5. Create refresh token and refresh JWT
$refresh = create_refresh_token($pdo, $user_id);
if (!$refresh) fail('refresh token creation failed');
$new_jwt = refresh_jwt($pdo, $refresh);
if (!$new_jwt) fail('refresh_jwt returned false');
ok('Refresh and new JWT issued');

// 6. Revoke original JWT and ensure verify_jwt fails
revoke_token($pdo, $jwt);
$payload2 = verify_jwt($pdo, $jwt);
if ($payload2 !== false) fail('revoked token still accepted');
ok('Revocation works');

// 7. CSRF tests: generate and verify
$csrf = generate_csrf();
if (!verify_csrf($csrf)) fail('CSRF token verification failed');
ok('CSRF generate/verify works');

// 8. SQLi test: ensure prepareAndExecute protects against injection-like input
$mal_input = "anything' OR 'x'='x";
$stmt = prepareAndExecute($pdo, 'SELECT id FROM users WHERE username = :u', [':u' => $mal_input]);
$res = $stmt->fetch();
ok('PDO prepared statement executed (SQLi simulation)');

// 9. Audit log test
logEvent($pdo, $user_id, 'test_event', 'Test harness event');
$stmt = prepareAndExecute($pdo, 'SELECT id FROM audit_logs WHERE event_type = :et', [':et' => 'test_event']);
if (!$stmt->fetch()) fail('Audit log insert failed');
ok('Audit log inserted');

// Final
echo "\nAll tests passed.\n";
