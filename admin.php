<?php
require_once 'config.php';
require_once 'auth.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Командный пункт // NERV</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
<div class="header-inner">
    <a href="index.php" class="logo"><span class="logo-mark">UP</span><span class="logo-text">UNLUCK PHOTO<small>COMMAND CENTER</small></span></a>
    <nav class="nav"><a href="index.php">← САЙТ</a><a href="logout.php">ВЫХОД</a></nav>
</div>
</header>
<main class="container page-pad">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
            <h1 class="page-title">КОМАНДНЫЙ <em>ПУНКТ</em></h1>
            <div class="section-jp">指揮所 // COURSE CONTROL</div>
        </div>
        <button class="btn btn-primary" onclick="openModal()">➕ НОВАЯ ДОИЛКА</button>
    </div>
    <div id="grid" class="console-grid"></div>
</main>

<div id="modal" class="modal-overlay">
    <div class="modal">
        <div class="terminal-head"><span>НОВАЯ ДОИЛКА</span><span>OP-NEW</span></div>
        <div class="terminal-body">
            <form id="addForm">
                <div class="field"><label>НАЗВАНИЕ</label><input name="title" required></div>
                <div class="field"><label>SLUG (ЛАТИНИЦА)</label><input name="slug" required placeholder="novaia-operatsiia"></div>
                <div class="field"><label>СЕКТОР / КАТЕГОРИЯ</label><input name="category" required placeholder="Портрет"></div>
                <div class="field"><label>УРОВЕНЬ</label>
                    <select name="level" style="width:100%; padding:13px; background:#000; border:1px solid var(--line-soft); color:var(--text); font-family:var(--mono);">
                        <option>Начинающий</option><option>Средний</option><option>Продвинутый</option>
                    </select>
                </div>
                <div class="field"><label>ЦЕНА (₽)</label><input type="number" name="price" min="0" required></div>
                <div class="field"><label>ЧАСЫ</label><input type="number" name="duration_hours" min="1" required></div>
                <div class="field"><label>ПРЕПОД</label><input name="teacher" required></div>
                <div class="field"><label>БРИФИНГ</label><textarea name="description" rows="4" required style="width:100%; padding:13px; background:#000; border:1px solid var(--line-soft); color:var(--text); font-family:var(--mono);"></textarea></div>
                <div class="field"><label>ИЗОБРАЖЕНИЕ</label>
                    <div class="upload-zone"><input type="file" id="addImage" accept="image/*" required><span>📷 ФАЙЛ ОПЕРАЦИИ (JPG/PNG/WEBP ≤5MB)</span></div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-ghost" onclick="closeModal()">ОТМЕНА</button>
                    <button type="submit" class="btn btn-primary">СОЗДАТЬ</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="toast" class="toast"></div>

<script>
async function load() {
    const res = await fetch('api.php?action=list');
    const data = await res.json();
    const grid = document.getElementById('grid');
    if (!data.length) { grid.innerHTML = '<div class="empty">⚠ ОПЕРАЦИЙ НЕТ</div>'; return; }
    grid.innerHTML = data.map(c => {
        const img = c.image || 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80';
        return `
        <div class="console-card">
            <img class="preview" src="${img}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80';">
            <input value="${esc(c.title)}" onchange="upd(${c.id},'title',this.value)" placeholder="НАЗВАНИЕ">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                <input value="${esc(c.category)}" onchange="upd(${c.id},'category',this.value)" placeholder="СЕКТОР">
                <input value="${esc(c.level)}" onchange="upd(${c.id},'level',this.value)" placeholder="УРОВЕНЬ">
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                <input type="number" value="${c.price}" onchange="upd(${c.id},'price',this.value)" placeholder="ЦЕНА">
                <input type="number" value="${c.duration_hours}" onchange="upd(${c.id},'duration_hours',this.value)" placeholder="ЧАСЫ">
            </div>
            <input value="${esc(c.teacher)}" onchange="upd(${c.id},'teacher',this.value)" placeholder="ПИЛОТ">
            <textarea rows="3" onchange="upd(${c.id},'description',this.value)" placeholder="БРИФИНГ">${esc(c.description)}</textarea>
            <div class="upload-zone"><input type="file" accept="image/*" onchange="uploadImage(${c.id}, this)"><span>📷 ЗАГРУЗИТЬ НОВОЕ ФОТО</span></div>
            <button class="btn btn-danger btn-sm" style="width:100%;" onclick="del(${c.id})">🗑 УНИЧТОЖИТЬ</button>
        </div>`;
    }).join('');
}
function esc(s){return String(s??'').replace(/"/g,'&quot;').replace(/</g,'&lt;');}
async function upd(id, field, value) {
    const fd = new FormData(); fd.append('action','update'); fd.append('id',id); fd.append(field,value);
    await fetch('api.php',{method:'POST',body:fd}); showToast('✓ СОХРАНЕНО');
}
async function uploadImage(id, input) {
    if (!input.files[0]) return;
    const fd = new FormData(); fd.append('action','upload'); fd.append('image', input.files[0]);
    const d = await (await fetch('api.php',{method:'POST',body:fd})).json();
    if (d.ok) { await upd(id,'image',d.url); showToast('✓ ФОТО ОБНОВЛЕНО'); load(); }
    else showToast('⚠ ' + d.error, true);
}
async function del(id) {
    if(!confirm('УНИЧТОЖИТЬ ОПЕРАЦИЮ?')) return;
    const fd = new FormData(); fd.append('action','delete'); fd.append('id',id);
    await fetch('api.php',{method:'POST',body:fd}); showToast('🗑 УНИЧТОЖЕНО'); load();
}
function openModal(){ document.getElementById('modal').classList.add('active'); }
function closeModal(){ document.getElementById('modal').classList.remove('active'); document.getElementById('addForm').reset(); }
document.getElementById('addForm').addEventListener('submit', async e => {
    e.preventDefault();
    const fileInput = document.getElementById('addImage');
    if (!fileInput.files[0]) return showToast('⚠ ВЫБЕРИ ФОТО', true);
    const up = new FormData(); up.append('action','upload'); up.append('image', fileInput.files[0]);
    const ud = await (await fetch('api.php',{method:'POST',body:up})).json();
    if (!ud.ok) return showToast('⚠ ' + ud.error, true);
    const fd = new FormData(e.target); fd.append('action','add'); fd.append('image', ud.url);
    const d = await (await fetch('api.php',{method:'POST',body:fd})).json();
    if (d.ok) { showToast('✓ ОПЕРАЦИЯ СОЗДАНА'); closeModal(); load(); } else showToast('⚠ ОШИБКА', true);
});
function showToast(msg, err=false) {
    const t = document.getElementById('toast');
    t.textContent = msg; t.className = 'toast show' + (err ? ' error' : '');
    setTimeout(() => t.className = 'toast', 2500);
}
load();
</script>
</body>
</html>