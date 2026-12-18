<?php
// Защита от повторного подключения
if (defined('CONFIG_LOADED')) return;
define('CONFIG_LOADED', true);

// Защита от повторного session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = '127.0.0.1';
$db   = 'photo_school';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

// Защита от повторного объявления функций
if (!function_exists('currentUser')) {
    function currentUser() { return $_SESSION['user'] ?? null; }
}
if (!function_exists('isAdmin')) {
    function isAdmin() { $u = currentUser(); return $u && ($u['role'] ?? '') === 'admin'; }
}
if (!function_exists('requireAdmin')) {
    function requireAdmin() { if (!isAdmin()) { header('Location: login.php'); exit; } }
}