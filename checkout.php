<?php
require_once 'config.php';
require_once 'auth.php';
if (!currentUser()) { header('Location: login.php?redirect=checkout.php'); exit; }
if (empty($_SESSION['cart'])) { header('Location: cart.php'); exit; }
$user = currentUser();
$ids = array_keys($_SESSION['cart']);
$in = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id IN ($in)");
$stmt->execute($ids);
$courses = $stmt->fetchAll();
$total = array_sum(array_column($courses, 'price'));
$done = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'paid')");
        $stmt->execute([$user['id'], $total]);
        $orderId = $pdo->lastInsertId();
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, course_id, price) VALUES (?,?,?)");
        foreach ($courses as $c) $stmt->execute([$orderId, $c['id'], $c['price']]);
        $pdo->commit();
        unset($_SESSION['cart']);
        $done = true;
    } catch (Exception $e) { $pdo->rollBack(); $error = 'ОШИБКА СИСТЕМЫ. ПОВТОРИТЕ ПРОТОКОЛ.'; }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Протокол синхронизации // NERV</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
<div class="header-inner">
    <a href="index.php" class="logo"><span class="logo-mark">N</span><span class="logo-text">NERV PHOTO</span></a>
</div>
</header>
<main class="container page-pad" style="max-width:640px;">
<?php if ($done): ?>
    <div class="success-box">
        <h2>✓ СИНХРОНИЗАЦИЯ ЗАВЕРШЕНА</h2>
        <p>Доступ к модулям открыт. Пилот <?= htmlspecialchars($user['name']) ?>, ожидайте брифинг на канале связи.</p>
        <a href="index.php" class="btn btn-primary">[ НА ГЛАВНУЮ ]</a>
    </div>
<?php else: ?>
    <h1 class="page-title">ПРОТОКОЛ <em>СИНХРОНИЗАЦИИ</em></h1>
    <div class="section-jp" style="margin-bottom:26px;">同期プロトコル // CHECKOUT</div>
    <?php if ($error): ?><div class="alert-error"><?= $error ?></div><?php endif; ?>
    <div class="terminal">
        <div class="terminal-head"><span>ЗАГРУЖЕННЫЕ МОДУЛИ</span><span>SECURITY: ALPHA</span></div>
        <div class="terminal-body">
            <?php foreach ($courses as $c): ?>
                <div class="synchro-row"><span><?= htmlspecialchars($c['title']) ?></span><span><?= number_format($c['price'], 0, '.', ' ') ?> ₽</span></div>
            <?php endforeach; ?>
            <div class="synchro-row total"><span>ИТОГО</span><span><?= number_format($total, 0, '.', ' ') ?> ₽</span></div>
            <form method="POST" style="margin-top:22px;">
                <button name="place_order" class="btn btn-primary btn-lg" style="width:100%;">[ ПОДТВЕРДИТЬ СИНХРОНИЗАЦИЮ И ОПЛАТИТЬ ]</button>
            </form>
            <div class="terminal-note">НАЖИМАЯ КНОПКУ, ВЫ СОГЛАШАЕТЕСЬ С ПРОТОКОЛОМ ОБРАБОТКИ ДАННЫХ.</div>
            <div class="terminal-note"><a href="cart.php">← ВЕРНУТЬСЯ К ЗАГРУЗКЕ</a></div>
        </div>
    </div>
<?php endif; ?>
</main>
</body>
</html>