<?php
require_once 'config.php';
require_once 'auth.php';
if (currentUser()) { header('Location: index.php'); exit; }
$error = ''; $success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = registerUser($pdo, $_POST['name'] ?? '', $_POST['email'] ?? '', $_POST['password'] ?? '');
    if (!empty($result['ok'])) $success = true; else $error = $result['error'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Регистрация пилота // NERV</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="terminal">
    <div class="terminal-head"><span>ВЕРБОВОЧНЫЙ ТЕРМИНАЛ</span><span>⚠</span></div>
    <div class="terminal-body">
        <?php if ($success): ?>
            <div class="alert-error" style="border-color:var(--green); color:var(--green); background:rgba(53,208,127,.08);">✓ РЕГИСТРАЦИЯ ПРИНЯТА. ПРОЙДИТЕ АВТОРИЗАЦИЮ.</div>
            <a href="login.php" class="btn btn-primary btn-lg" style="width:100%;">[ УСТАНОВИТЬ СВЯЗЬ ]</a>
        <?php else: ?>
            <?php if ($error): ?><div class="alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="POST">
                <div class="field"><label>ИМЯ ОПЕРАТОРА</label><input type="text" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"></div>
                <div class="field"><label>КАНАЛ СВЯЗИ (EMAIL)</label><input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></div>
                <div class="field"><label>КОДОДОВОЕ СЛОВО (МИН. 6)</label><input type="password" name="password" required minlength="6"></div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">[ ПОДТВЕРДИТЬ РЕГИСТРАЦИЮ ]</button>
            </form>
            <div class="terminal-note">УЖЕ В СИСТЕМЕ? <a href="login.php">АВТОРИЗАЦИЯ</a></div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>