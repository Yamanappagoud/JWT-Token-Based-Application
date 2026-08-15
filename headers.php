<?php
// headers.php - CORS and CSP helpers

/**
 * setCorsHeaders
 * @param array $origins
 * @param array $methods
 * @param bool $credentials
 */
function setCorsHeaders(array $origins = ['*'], array $methods = ['GET', 'POST', 'OPTIONS'], bool $credentials = false): void {
    // Note: using '*' with credentials is not allowed by browsers
    $origin = implode(', ', $origins);
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Access-Control-Allow-Methods: ' . implode(', ', $methods));
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    if ($credentials) header('Access-Control-Allow-Credentials: true');
}

/**
 * setCspHeaders
 * @param array $directives
 */
function setCspHeaders(array $directives = []): void {
    $parts = [];
    foreach ($directives as $k => $v) {
        $parts[] = $k . ' ' . (is_array($v) ? implode(' ', $v) : $v);
    }
    header('Content-Security-Policy: ' . implode('; ', $parts));
}
