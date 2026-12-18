<?php
require_once 'config.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Публичное: добавление в корзину
if ($action === 'add_to_cart') {
    $id = (int)$_POST['course_id'];
    $_SESSION['cart'][$id] = 1;
    echo json_encode(['ok' => true, 'count' => array_sum($_SESSION['cart'])]);
    exit;
}

require_once 'auth.php';
requireAdmin();

// Загрузка изображения
if ($action === 'upload') {
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['error' => 'Ошибка загрузки файла']);
        exit;
    }
    
    $file = $_FILES['image'];
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        echo json_encode(['error' => 'Разрешены только JPG, PNG, WEBP']);
        exit;
    }
    
    if ($file['size'] > 5 * 1024 * 1024) {
        echo json_encode(['error' => 'Файл слишком большой (макс 5MB)']);
        exit;
    }
    
    $filename = uniqid('course_') . '.' . $ext;
    $uploadDir = __DIR__ . '/uploads/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $destination = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        echo json_encode(['ok' => true, 'url' => 'uploads/' . $filename]);
    } else {
        echo json_encode(['error' => 'Не удалось сохранить файл']);
    }
    exit;
}

if ($action === 'list') {
    echo json_encode($pdo->query("SELECT * FROM courses ORDER BY id DESC")->fetchAll());
    exit;
}

if ($action === 'add') {
    $stmt = $pdo->prepare("INSERT INTO courses (title, slug, category, level, price, duration_hours, teacher, description, image, is_active) VALUES (?, ?, 'Общее', 'Начинающий', 0, 0, '', '', '', 1)");
    $stmt->execute([$_POST['title'] ?? 'Новый курс', $_POST['slug'] ?? 'course-'.time()]);
    echo json_encode(['ok' => true, 'id' => $pdo->lastInsertId()]);
    exit;
}

if ($action === 'update') {
    $id = (int)$_POST['id'];
    $allowed = ['title', 'slug', 'category', 'level', 'price', 'duration_hours', 'teacher', 'description', 'image', 'is_active'];
    foreach ($_POST as $key => $val) {
        if ($key !== 'action' && $key !== 'id' && in_array($key, $allowed)) {
            $stmt = $pdo->prepare("UPDATE courses SET $key = ? WHERE id = ?");
            $stmt->execute([$val, $id]);
            break;
        }
    }
    echo json_encode(['ok' => true]);
    exit;
}

if ($action === 'delete') {
    $id = (int)$_POST['id'];
    // Удаляем файл с диска
    $stmt = $pdo->prepare("SELECT image FROM courses WHERE id = ?");
    $stmt->execute([$id]);
    $course = $stmt->fetch();
    if ($course && $course['image'] && strpos($course['image'], 'uploads/') === 0) {
        $file = __DIR__ . '/' . $course['image'];
        if (file_exists($file)) unlink($file);
    }
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['ok' => true]);
    exit;
}

echo json_encode(['error' => 'Unknown action']);