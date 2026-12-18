<?php
require_once 'config.php';
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM courses WHERE slug = ? AND is_active = 1");
$stmt->execute([$slug]);
$course = $stmt->fetch();
if (!$course) { header('HTTP/1.0 404 Not Found'); die('ОПЕРАЦИЯ НЕ НАЙДЕНА'); }
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($course['title']) ?> // UNLUCK PHOTO</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
<div class="header-inner">
    <a href="index.php" class="logo"><span class="logo-mark">UP</span><span class="logo-text"> UNLUCK PHOTO<small>Курсы для фотографов</small></span></a>
    <nav class="nav">
        <a href="index.php">← КАТАЛОГ</a>
        <a href="cart.php">ЗАГРУЗКА<?php if ($cartCount): ?><span class="badge"><?= $cartCount ?></span><?php endif; ?></a>
    </nav>
</div>
</header>

<main class="container">
<div class="dossier">
    <div class="dossier-media">
    <img src="<?= $course['image'] ? htmlspecialchars($course['image']) : 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=80' ?>"
         alt="<?= htmlspecialchars($course['title']) ?>"
         onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=80';">
    <span class="corner-tr"></span>
    <span class="corner-bl"></span>
</div>
    <div>
        <div class="section-tag">// ДОСЬЕ ОПЕРАЦИИ OP-<?= str_pad($course['id'], 3, '0', STR_PAD_LEFT) ?> 作戦記録</div>
        <h1><?= htmlspecialchars($course['title']) ?></h1>
        <div>
            <span class="tag"><?= htmlspecialchars($course['category']) ?></span>
            <span class="tag tag-level"><?= htmlspecialchars($course['level']) ?></span>
        </div>
        <div class="kv-grid">
            <div class="kv"><div class="k">ПРЕПОД</div><div class="v"><?= htmlspecialchars($course['teacher']) ?></div></div>
            <div class="kv"><div class="k">ДЛИТЕЛЬНОСТЬ</div><div class="v"><?= (int)$course['duration_hours'] ?> Ч</div></div>
        </div>
        <div class="total-row">
            <span style="color:var(--muted); letter-spacing:2px;">СТОИМОСТЬ ДОСТУПА</span>
            <span class="t"><?= number_format($course['price'], 0, '.', ' ') ?> ₽</span>
        </div>
        <form onsubmit="addToCart(event, this)">
            <input type="hidden" name="action" value="add_to_cart">
            <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
            <button class="btn btn-primary btn-lg" style="width:100%;">[ ИНИЦИИРОВАТЬ ОБУЧЕНИЕ ]</button>
        </form>
        <div class="briefing">
            <h3>// БРИФИНГ 任務概要</h3>
            <p><?= nl2br(htmlspecialchars($course['description'])) ?></p>
        </div>
    </div>
</div>
</main>

<footer class="footer"><div class="container"><div class="f3">HIDEN TALENT🔥🔥🔥🔥🔥🔥🔥🔥KEEP IT HIDEN🔥🔥🔥🔥🔥🔥🔥</div></div></footer>
<div id="toast" class="toast">✓ МОДУЛЬ ДОБАВЛЕН В КОРЗИНУ</div>
<script>
async function addToCart(e, form) {
    e.preventDefault();
    const res = await fetch('api.php', { method: 'POST', body: new FormData(form) });
    if ((await res.json()).ok) {
        const t = document.getElementById('toast');
        t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 2500);
    }
}
</script>
</body>
</html>