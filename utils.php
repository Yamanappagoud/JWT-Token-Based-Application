<?php
// utils.php - small convenience helpers

/**
 * get_request_bearer_token - reads Authorization header or cookie
 * @return string|null
 */
function get_request_bearer_token(): ?string {
    $headers = getallheaders();
    if (!empty($headers['Authorization'])) {
        if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $m)) return $m[1];
    }
    if (!empty($headers['authorization'])) {
        if (preg_match('/Bearer\s(\S+)/', $headers['authorization'], $m)) return $m[1];
    }
    if (!empty($_COOKIE['auth_token'])) return $_COOKIE['auth_token'];
    return null;
}

/**
 * send_json - helper to send JSON response with code
 */
function send_json($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * safe_html - escape for output
 */
function safe_html($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
