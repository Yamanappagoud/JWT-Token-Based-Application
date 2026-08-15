<?php
// config.php
// Update these values for your environment

// Database connection
define('DB_DSN', 'mysql:host=127.0.0.1;port=3307;dbname=wbox_security_demo;charset=utf8mb4');
define('DB_USER', 'root');
define('DB_PASS', '');

// Secret key — MUST be replaced in production with a secure random value.
// Example generator (PHP CLI): base64_encode(random_bytes(32));
if (!defined('SECRET_KEY')) define('SECRET_KEY', 'change_this_to_a_secure_random_32_bytes');

// Token lifetimes
define('JWT_TTL', 3600);               // 1 hour
define('REFRESH_TTL', 60*60*24*7);     // 7 days

// Misc
define('APP_NAME', 'wbox_security');
