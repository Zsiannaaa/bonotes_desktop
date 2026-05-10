<?php

/**
 * Database Connection
 * 
 * Uses PDO with prepared statements for security.
 * Default XAMPP credentials: root / (empty password)
 */

$host = (string) env('DB_HOST', 'localhost');
$dbname = (string) env('DB_NAME', 'bonotes_desktop');
$username = (string) env('DB_USER', 'root');
$password = (string) env('DB_PASS', '');
$charset = (string) env('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
