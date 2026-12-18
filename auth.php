<?php
require_once 'config.php';

if (!function_exists('registerUser')) {
    function registerUser(PDO $pdo, string $name, string $email, string $password): array {
        $name = trim($name);
        $email = trim(mb_strtolower($email));
        
        if (mb_strlen($name) < 2) return ['error' => 'Имя слишком короткое'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return ['error' => 'Некорректный email'];
        if (strlen($password) < 6) return ['error' => 'Пароль должен быть не менее 6 символов'];
        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) return ['error' => 'Пользователь с таким email уже существует'];
        
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'user')");
        $stmt->execute([$name, $email, $hash]);
        
        return ['ok' => true, 'id' => $pdo->lastInsertId()];
    }
}

if (!function_exists('loginUser')) {
    function loginUser(PDO $pdo, string $email, string $password): array {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([trim(mb_strtolower($email))]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['error' => 'Неверный email или пароль'];
        }
        
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        return ['ok' => true, 'user' => $user];
    }
}

if (!function_exists('logoutUser')) {
    function logoutUser(): void {
        $_SESSION = [];
        session_destroy();
    }
}