<?php
// init.php — bootstrap for the library & demo
// Place this file in /wbox_security/

// Load config and helpers
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/sql.php';
require_once __DIR__ . '/jwt.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/cookie.php';
require_once __DIR__ . '/log.php';
require_once __DIR__ . '/headers.php';
require_once __DIR__ . '/utils.php';

// Start session if needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create PDO instance available as $pdo
try {
    $pdo = get_pdo();
} catch (Exception $e) {
    error_log('DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    echo "Database connection error. Check config.php and MySQL server.";
    exit;
}
