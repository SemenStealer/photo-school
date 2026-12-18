<?php
require_once 'config.php';
$search = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? '';
$level = $_GET['level'] ?? '';
$sort = $_GET['sort'] ?? 'new';

$sql = "SELECT * FROM courses WHERE is_active = 1";
$params = [];
if ($search !== '') {
    $sql .= " AND (title LIKE ? OR description LIKE ? OR teacher LIKE ?)";
    $like = "%$search%";
    $params = array_merge($params, [$like, $like, $like]);
}
if ($category !== '') { $sql .= " AND category = ?"; $params[] = $category; }
if ($level !== '')    { $sql .= " AND level = ?";    $params[] = $level; }
switch ($sort) {
    case 'price_asc':  $sql .= " ORDER BY price ASC"; break;
    case 'price_desc': $sql .= " ORDER BY price DESC"; break;
    case 'title':      $sql .= " ORDER BY title ASC"; break;
    default:           $sql .= " ORDER BY id DESC";
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$courses = $stmt->fetchAll();
$categories = $pdo->query("SELECT DISTINCT category FROM courses WHERE is_active=1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$levels     = $pdo->query("SELECT DISTINCT level FROM courses WHERE is_active=1 ORDER BY level")->fetchAll(PDO::FETCH_COLUMN);
$cartCount = array_sum($_SESSION['cart'] ?? []);
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UNLUCK PHOTO | Курсы для фотографов </title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
<div class="header-inner">
    <a href="index.php" class="logo">
        <span class="logo-mark">UP</span>
        <span class="logo-text">UNLUCK PHOTO<small>Курсы для фотографов</small></span>
    </a>
    <nav class="nav">
        <a href="#program">[[01] КУРСЫ]</a>
        <a href="cart.php">[[02] КОРЗИНА]<?php if ($cartCount): ?><span class="badge"><?= $cartCount ?></span><?php endif; ?></a>
        <?php if ($user): ?>
            <span class="user-name">[👤 <?= htmlspecialchars($user['name']) ?>]</span>
            <?php if (isAdmin()): ?><a href="admin.php" class="admin-link">Админка</a><?php endif; ?>
            <a href="logout.php">[[03]]ЛОГАУТ]</a>
        <?php else: ?>
            <a href="login.php">[[03]АВТОРИЗАЦИЯ]</a>
            <a href="register.php" class="btn-register">[[04]РЕГИСТРАЦИЯ]</a>
        <?php endif; ?>
    </nav>
</div>
</header>

<section class="hero">
    <div class="status-bar"><span class="status-dot"></span><span id="status-text">SYSTEM STATUS: NORMAL</span></div>
    <div><div class="warn-banner"><span>⚠ ВЕРБОВКА ФОТОГРАФОВ ОТКРЫТА</span></div></div>
    <div class="hero-jp">作戦概要: PHOTOGRAPHY MASTERY</div>
    <h1 class="hero-title">ТАКТИЧЕСКАЯ<br><em>ФОТОГРАФИЯ</em></h1>
    <p class="hero-sub">Освойте композицию, свет и ретушь с точностью боевой системы. Курс для тех, кто не терпит ошибок в кадре и стремится к абсолютному контролю над изображением.</p>

    <div class="countdown-label">ДО ПОВЫШЕНИЯ ЦЕНЫ</div>
    <div class="countdown" id="countdown">
        <div class="cd-box"><div class="cd-num" id="cd-d">00</div><div class="cd-label">ДНИ</div></div>
        <div class="cd-box"><div class="cd-num" id="cd-h">00</div><div class="cd-label">ЧАСЫ</div></div>
        <div class="cd-box"><div class="cd-num" id="cd-m">00</div><div class="cd-label">МИН</div></div>
        <div class="cd-box"><div class="cd-num" id="cd-s">00</div><div class="cd-label">СЕК</div></div>
    </div>

    <a href="#program" class="btn btn-primary btn-lg">[ ИНИЦИИРОВАТЬ ОБУЧЕНИЕ ]</a>
</section>

<main class="container" id="program">
    <div class="section-head">
        <div class="section-tag">// ДИАГНОСТИКА СИСТЕМЫ — Оперативные модули</div>
        <div class="section-jp">システム診断</div>
        <h2 class="section-title">Каталог операций</h2>
    </div>

    <form class="filters" method="GET">
        <input type="text" name="search" placeholder="ПОИСК: КУРС / ПРЕПОД" value="<?= htmlspecialchars($search) ?>">
        <select name="category">
            <option value="">ВСЕ СЕКТОРЫ</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>" <?= $category === $c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="level">
            <option value="">ЛЮБОЙ УРОВЕНЬ</option>
            <?php foreach ($levels as $l): ?>
                <option value="<?= htmlspecialchars($l) ?>" <?= $level === $l ? 'selected' : '' ?>><?= htmlspecialchars($l) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort">
            <option value="new"       <?= $sort==='new'?'selected':'' ?>>НОВЫЕ</option>
            <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>ЦЕНА ↑</option>
            <option value="price_desc"<?= $sort==='price_desc'?'selected':'' ?>>ЦЕНА ↓</option>
            <option value="title"     <?= $sort==='title'?'selected':'' ?>>ИМЯ</option>
        </select>
        <button class="btn btn-primary">ПРИМЕНИТЬ</button>
        <a href="index.php" class="btn btn-ghost">СБРОС</a>
    </form>

    <p class="results">&gt; АКТИВНЫХ ОПЕРАЦИЙ: <strong><?= count($courses) ?></strong>_</p>

    <?php if (!$courses): ?>
        <div class="empty">⚠ СИСТЕМА НЕ НАЙДЕНА. ИЗМЕНИТЕ ПАРАМЕТРЫ ЗАПРОСА.</div>
    <?php else: ?>
        <div class="grid">
        <?php foreach ($courses as $i => $c): ?>
            <article class="card">
                <div class="card-top">
                    <span class="card-id">OP-<?= str_pad($c['id'], 3, '0', STR_PAD_LEFT) ?></span>
                    <span class="card-cat"><?= htmlspecialchars($c['category']) ?> // <?= htmlspecialchars($c['level']) ?></span>
                </div>
                <a href="course.php?slug=<?= urlencode($c['slug']) ?>" class="card-media">
                    <img src="<?= $c['image'] ? htmlspecialchars($c['image']) : 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80' ?>"
                         alt="<?= htmlspecialchars($c['title']) ?>"
                         onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80';">
                </a>
                <div class="card-body">
                    <h3 class="card-title"><a href="course.php?slug=<?= urlencode($c['slug']) ?>"><?= htmlspecialchars($c['title']) ?></a></h3>
                    <div class="meta-row"><span class="meta-k">ПРЕПОДОВАТЕЛЬ</span><span class="meta-v"><?= htmlspecialchars($c['teacher']) ?></span></div>
                    <div class="meta-row"><span class="meta-k">ДЛИТЕЛЬНОСТЬ</span><span class="meta-v"><?= (int)$c['duration_hours'] ?> Ч</span></div>
                    <p class="card-desc"><?= htmlspecialchars(mb_substr(strip_tags($c['description']), 0, 110)) ?>…</p>
                    <div class="card-foot">
                        <span class="price"><?= number_format($c['price'], 0, '.', ' ') ?> ₽</span>
                        <div style="display:flex; gap:8px;">
                            <a href="course.php?slug=<?= urlencode($c['slug']) ?>" class="btn btn-ghost btn-sm">ПОДРОБНЕЕ</a>
                            <form onsubmit="addToCart(event, this)">
                                <input type="hidden" name="action" value="add_to_cart">
                                <input type="hidden" name="course_id" value="<?= $c['id'] ?>">
                                <button class="btn btn-primary btn-sm">+ В КОРЗИНУ</button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="footer">
    <div class="container">
        <div class="f1">UNLUCK PHOTO DIVISION</div>
        <div class="f2">© <?= date('Y') ?> ALL RIGHTS RESERVED.</div>
        <div class="f3">Привет)))) Класный сайт))))) Pososi moi hui a)))</div>
    </div>
</footer>

<div id="toast" class="toast">✓ МОДУЛЬ ДОБАВЛЕН В КОРЗИНУ</div>

<script>
async function addToCart(e, form) {
    e.preventDefault();
    const res = await fetch('api.php', { method: 'POST', body: new FormData(form) });
    const data = await res.json();
    if (data.ok) {
        let badge = document.querySelector('.badge');
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'badge'; badge.textContent = '0';
            document.querySelector('a[href="cart.php"]').appendChild(badge);
        }
        badge.textContent = parseInt(badge.textContent) + 1;
        const toast = document.getElementById('toast');
        toast.classList.add('show');
        clearTimeout(window.__tt);
        window.__tt = setTimeout(() => toast.classList.remove('show'), 2500);
    }
}

// Обратный отсчёт (72 часа, хранится в localStorage)
(function () {
    const KEY = 'nerv_deadline';
    let end = +localStorage.getItem(KEY);
    if (!end || end < Date.now()) { end = Date.now() + 72 * 3600 * 1000; localStorage.setItem(KEY, end); }
    const p = n => String(n).padStart(2, '0');
    setInterval(() => {
        let diff = Math.max(0, end - Date.now());
        const d = Math.floor(diff / 864e5); diff -= d * 864e5;
        const h = Math.floor(diff / 36e5);  diff -= h * 36e5;
        const m = Math.floor(diff / 6e4);   diff -= m * 6e4;
        const s = Math.floor(diff / 1e3);
        document.getElementById('cd-d').textContent = p(d);
        document.getElementById('cd-h').textContent = p(h);
        document.getElementById('cd-m').textContent = p(m);
        document.getElementById('cd-s').textContent = p(s);
    }, 1000);
})();

// Циклическая смена статуса
(function () {
    const msgs = ['SYSTEM STATUS: NORMAL', 'UNLUCK DRIVE: ACTIVE', '作戦概要: PHOTOGRAPHY MASTERY', 'PHOTOGRAPHER WANTED: YES'];
    let i = 0;
    setInterval(() => { i = (i + 1) % msgs.length; document.getElementById('status-text').textContent = msgs[i]; }, 2600);
})();
</script>
</body>
</html>