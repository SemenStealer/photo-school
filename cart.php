<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'])) { $_SESSION['cart'][(int)$_POST['course_id']] = 1; header('Location: cart.php'); exit; }
    if (isset($_POST['remove'])) { unset($_SESSION['cart'][(int)$_POST['course_id']]); header('Location: cart.php'); exit; }
    if (isset($_POST['clear'])) { unset($_SESSION['cart']); header('Location: cart.php'); exit; }
}
$items = []; $total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id IN ($in)");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $c) { $items[] = $c; $total += (float)$c['price']; }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Загрузка модулей // UNLUCK</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
<div class="header-inner">
    <a href="index.php" class="logo"><span class="logo-mark">UP</span><span class="logo-text">UNLUCK PHOTO</span></a>
    <nav class="nav"><a href="index.php">← КАТАЛОГ</a></nav>
</div>
</header>
<main class="container page-pad">
    <h1 class="page-title">ЗАГРУЗКА <em>В КОРЗИНУ</em></h1>
    <div class="section-jp" style="margin-bottom:28px;">同期オプション // LOADING BAY</div>

    <?php if (!$items): ?>
        <div class="empty">
            <p>⚠ ОТСЕКИ ПУСТЫ. КУПИТЕ КУРС.</p>
            <a href="index.php" class="btn btn-primary" style="margin-top:18px;">[ К КАТАЛОГУ ]</a>
        </div>
    <?php else: ?>
        <?php foreach ($items as $c): ?>
        <div class="load-item">
            <img class="load-img" src="<?= $c['image'] ? htmlspecialchars($c['image']) : 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=200&q=80' ?>"
                 onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=200&q=80';">
            <div class="load-info">
                <h3><?= htmlspecialchars($c['title']) ?></h3>
                <p>ПРЕПОД: <?= htmlspecialchars($c['teacher']) ?> // OP-<?= str_pad($c['id'], 3, '0', STR_PAD_LEFT) ?></p>
            </div>
            <div class="load-price"><?= number_format($c['price'], 0, '.', ' ') ?> ₽</div>
            <form method="POST">
                <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
                <button name="remove" class="btn btn-danger btn-sm">✕</button>
            </form>
        </div>
        <?php endforeach; ?>
        <div class="total-row">
            <span style="letter-spacing:2px; color:var(--muted);">ИТОГО СИНХРОНИЗАЦИЯ:</span>
            <span class="t"><?= number_format($total, 0, '.', ' ') ?> ₽</span>
        </div>
        <div class="actions-row">
            <form method="POST" style="flex:1"><button name="clear" class="btn btn-ghost btn-lg" style="width:100%;">[ ОЧИСТИТЬ ]</button></form>
            <a href="checkout.php" class="btn btn-primary btn-lg" style="flex:2;">[ ПЕРЕЙТИ К СИНХРОНИЗАЦИИ → ]</a>
        </div>
    <?php endif; ?>
</main>
</body>
</html>