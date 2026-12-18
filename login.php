<?php
require_once 'config.php';
require_once 'auth.php';
if (currentUser()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = loginUser($pdo, $_POST['email'] ?? '', $_POST['password'] ?? '');
    if (!empty($result['ok'])) { header("Location: " . ($_GET['redirect'] ?? 'index.php')); exit; }
    else { $error = $result['error'] ?? 'ОШИБКА ДОСТУПА'; }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Авторизация // NERV</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="terminal">
    <div class="terminal-head"><span>СИСТЕМА АУТЕНТИФИКАЦИИ</span><span id="st">●</span></div>
    <div class="terminal-body">
        <?php if ($error): ?><div class="alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
            <div class="field"><label>КАНАЛ СВЯЗИ (EMAIL)</label><input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></div>
            <div class="field"><label>КОДОДОВОЕ СЛОВО</label><input type="password" name="password" required></div>
            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">[ УСТАНОВИТЬ СВЯЗЬ ]</button>
        </form>
        <div class="terminal-note">НЕТ ДОПУСКА? <a href="register.php">ЗАПРОСИТЬ РЕГИСТРАЦИЮ</a></div>
        <div class="terminal-note"><a href="index.php">← ОТМЕНА</a></div>
    </div>
</div>
</body>
</html>