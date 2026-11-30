<?php
// Database configuration for XAMPP / MySQL
$DB_HOST = '127.0.0.1';
$DB_NAME = 'sdms_v2';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:2rem;color:#b91c1c;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;margin:2rem;">
        <h2>Database Connection Failed</h2>
        <p>Could not connect to <strong>sdms_v2</strong>. Make sure MySQL is running in XAMPP and you have imported <code>database/sdms_v2.sql</code>.</p>
        <small>' . htmlspecialchars($e->getMessage()) . '</small>
    </div>');
}
