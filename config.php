<?php
// Core Application Configuration & Database Connection
// File: config.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Change for production
define('DB_PASS', '');     // Change for production
define('DB_NAME', 'fatwa_guide');

define('APP_URL', 'http://localhost/fatwa-guide/php-app'); // Update based on your local server setup

// Connect to Database using PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
    // In production, log this error instead of showing it
    die("Database Connection Failed: " . $e->getMessage() . "<br>Please run the database.sql script in phpMyAdmin first.");
}

// Simple Helper Functions
function generateTrackingId() {
    return 'FG-' . date('Y') . '-' . mt_rand(1000, 9999);
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
