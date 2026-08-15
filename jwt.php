<?php
// jwt.php - JWT generation, verification, refresh, revoke and access helpers

// base64url helpers
function base64url_encode(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}
function base64url_decode(string $data): string {
    $remainder = strlen($data) % 4;
    if ($remainder) $data .= str_repeat('=', 4 - $remainder);
    return base64_decode(strtr($data, '-_', '+/'));
}

/**
 * generate_jwt
 *
 * @param int $user_id
 * @param array $roles
 * @return string
 */
function generate_jwt(int $user_id, array $roles = []): string {
    $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
    $payload = json_encode([
        'sub' => $user_id,
        'roles' => $roles,
        'iat' => time(),
        'exp' => time() + JWT_TTL
    ]);
    $segments = [base64url_encode($header), base64url_encode($payload)];
    $signing_input = implode('.', $segments);
    $signature = hash_hmac('sha256', $signing_input, SECRET_KEY, true);
    $segments[] = base64url_encode($signature);
    return implode('.', $segments);
}

/**
 * verify_jwt
 *
 * @param PDO $pdo
 * @param string $jwt
 * @return array|false Returns payload array on success, false on failure
 */
function verify_jwt(PDO $pdo, string $jwt) {
    $parts = explode('.', $jwt);
    if (count($parts) !== 3) return false;
    list($h, $p, $s) = $parts;
    $sig = base64url_decode($s);
    $expected = hash_hmac('sha256', $h . '.' . $p, SECRET_KEY, true);
    if (!hash_equals($expected, $sig)) return false;
    $payload = json_decode(base64url_decode($p), true);
    if (!$payload) return false;
    if (isset($payload['exp']) && $payload['exp'] < time()) return false;
    // Blacklist check
    $stmt = prepareAndExecute($pdo, 'SELECT id FROM token_blacklist WHERE token = :token LIMIT 1', [':token' => $jwt]);
    if ($stmt->fetch()) return false;
    return $payload;
}

/**
 * create_refresh_token
 *
 * @param PDO $pdo
 * @param int $user_id
 * @return string refresh token
 */
function create_refresh_token(PDO $pdo, int $user_id): string {
    $token = bin2hex(random_bytes(64));
    $expires = date('Y-m-d H:i:s', time() + REFRESH_TTL);
    prepareAndExecute($pdo, 'INSERT INTO refresh_tokens (user_id, refresh_token, expires_at) VALUES (:uid, :rt, :ex)', [
        ':uid' => $user_id,
        ':rt' => $token,
        ':ex' => $expires
    ]);
    return $token;
}

/**
 * refresh_jwt
 *
 * @param PDO $pdo
 * @param string $refresh_token
 * @return string|false new JWT or false
 */
function refresh_jwt(PDO $pdo, string $refresh_token) {
    $stmt = prepareAndExecute($pdo, 'SELECT user_id, expires_at FROM refresh_tokens WHERE refresh_token = :rt LIMIT 1', [':rt' => $refresh_token]);
    $row = $stmt->fetch();
    if (!$row) return false;
    if (strtotime($row['expires_at']) < time()) return false;
    // fetch user roles
    $stmt2 = prepareAndExecute($pdo, 'SELECT roles FROM users WHERE id = :id LIMIT 1', [':id' => $row['user_id']]);
    $user = $stmt2->fetch();
    $roles = $user ? array_map('trim', explode(',', $user['roles'])) : [];
    return generate_jwt((int)$row['user_id'], $roles);
}

/**
 * revoke_token - blacklist a JWT
 *
 * @param PDO $pdo
 * @param string $token
 * @return bool
 */
function revoke_token(PDO $pdo, string $token): bool {
    prepareAndExecute($pdo, 'INSERT INTO token_blacklist (token) VALUES (:token)', [':token' => $token]);
    return true;
}

/**
 * delete_refresh_token - remove a refresh token from DB
 *
 * @param PDO $pdo
 * @param string $refresh_token
 */
function delete_refresh_token(PDO $pdo, string $refresh_token): void {
    prepareAndExecute($pdo, 'DELETE FROM refresh_tokens WHERE refresh_token = :rt', [':rt' => $refresh_token]);
}

/**
 * isAuthenticated - tries to extract JWT from Authorization header or cookie and verifies.
 *
 * @param PDO $pdo
 * @return array|false payload or false
 */
function isAuthenticated(PDO $pdo) {
    $jwt = null;
    // Authorization header
    $headers = getallheaders();
    if (!empty($headers['Authorization'])) {
        if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            $jwt = $matches[1];
        } elseif (preg_match('/Bearer\s(\S+)/', $headers['authorization'], $matches)) {
            $jwt = $matches[1];
        }
    }
    // fallback cookie
    if (!$jwt && !empty($_COOKIE['auth_token'])) {
        $jwt = $_COOKIE['auth_token'];
    }
    if (!$jwt) return false;
    return verify_jwt($pdo, $jwt);
}

/**
 * requireRole - ensure the current user has a specific role. Exits with 403 if not.
 *
 * @param PDO $pdo
 * @param string $role
 * @return void
 */
function requireRole(PDO $pdo, string $role): void {
    $payload = isAuthenticated($pdo);
    if (!$payload) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Not authenticated']);
        exit;
    }
    $roles = isset($payload['roles']) ? $payload['roles'] : [];
    if (!in_array($role, $roles, true)) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Insufficient privileges']);
        exit;
    }
}
