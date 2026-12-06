<?php
require_once __DIR__ . '/_init.php';
$productCount = (int)$pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();
$categoryCount = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$adminCount = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
?>
<!doctype html><html lang="sq"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard — Shija</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body>
<?php require __DIR__ . '/_sidebar.php'; ?><main class="admin-main"><div class="topbar"><div><p class="eyebrow">PANELI I KONTROLLIT</p><h1>Përshëndetje, <?= e($_SESSION['admin_username'] ?? 'Admin') ?>.</h1></div><a class="button button-light" href="../index.php" target="_blank">Shiko menunë ↗</a></div><?php show_flash(); ?>
<div class="stats-grid"><article class="stat-card"><span>Artikuj në menu</span><strong><?= $productCount ?></strong><small>Produkte gjithsej</small></article><article class="stat-card"><span>Kategori</span><strong><?= $categoryCount ?></strong><small>Grupe të menusë</small></article><article class="stat-card"><span>Llogari admini</span><strong><?= $adminCount ?></strong><small>Përdorues të panelit</small></article></div>
<section class="welcome-panel"><div><p class="eyebrow">MENAXHIMI I MENUSË</p><h2>Gjithçka gati për përditësim.</h2><p>Shto një pjatë të re, përditëso çmimet ose organizo kategoritë. Ndryshimet shfaqen menjëherë në menunë publike.</p><a class="button" href="products.php">Menaxho artikujt →</a></div><div class="welcome-mark">S.</div></section>
</main></body></html>
