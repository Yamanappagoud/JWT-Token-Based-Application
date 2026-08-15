<?php
// test_db.php
require_once __DIR__ . '/config.php';

echo "Attempting to connect to the database...\n";

try {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5 // Set a 5-second timeout
    ];
    $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, $options);
    echo "✅ Connection Successful!\n";
} catch (PDOException $e) {
    echo "❌ Connection Failed: " . $e->getMessage() . "\n";
}