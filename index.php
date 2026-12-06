<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
$categories = $pdo->query(
    'SELECT c.id, c.name, mi.id AS item_id, mi.name AS item_name, mi.description, mi.price
     FROM categories c
     LEFT JOIN menu_items mi ON mi.category_id = c.id
     ORDER BY c.id, mi.id'
)->fetchAll();

$menu = [];
foreach ($categories as $row) {
    $id = (int)$row['id'];
    if (!isset($menu[$id])) {
        $menu[$id] = ['name' => $row['name'], 'items' => []];
    }
    if ($row['item_id'] !== null) {
        $menu[$id]['items'][] = [
            'name' => $row['item_name'],
            'description' => $row['description'],
            'price' => $row['price'],
        ];
    }
}
function e(string|null $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="sq">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Menuja digjitale e restorantit. Shiko ushqimet, pijet dhe ëmbëlsirat tona.">
  <title>Shija — Menu Digjitale</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">S</span><span>SHIJA<small>RESTORANT</small></span></a>
  <nav><a href="#menu">Menuja</a><a href="#about">Rreth nesh</a><a href="#contact">Kontakti</a></nav>
  <a class="header-cta" href="#menu">Shiko menunë <span>↗</span></a>
</header>

<main>
  <section class="hero">
    <div class="hero-copy">
      <p class="eyebrow"><span></span> E freskët. E përgatitur me dashuri.</p>
      <h1>Shije që<br><em>mbesin në mendje.</em></h1>
      <p class="hero-text">Përbërës të zgjedhur, receta të veçanta dhe momente të mira rreth tavolinës.</p>
      <a class="primary-button" href="#menu">Eksploro menunë <span>↓</span></a>
      <div class="hero-note"><strong>01</strong><span>Menu e përditësuar<br>direkt nga kuzhina</span></div>
    </div>
    <div class="hero-visual">
      <div class="hero-photo"></div>
      <div class="photo-stamp"><span>GATUAR</span><b>ME</b><span>KUJDES</span></div>
      <div class="hero-caption"><span>SHIJA E VËRTETË</span><span>EST. 2026</span></div>
    </div>
  </section>

  <section class="menu-section" id="menu">
    <div class="section-heading">
      <div><p class="eyebrow">ZGJIDH TË PREFERUARËN</p><h2>Menuja jonë<span>.</span></h2></div>
      <p>Çdo pjatë ka historinë e vet.<br>Zbulo çfarë kemi përgatitur sot.</p>
    </div>
    <div class="category-tabs" role="tablist" aria-label="Filtro kategoritë">
      <button class="filter-btn active" data-filter="all">Të gjitha</button>
      <?php foreach ($menu as $id => $category): ?>
        <button class="filter-btn" data-filter="cat-<?= $id ?>"><?= e($category['name']) ?></button>
      <?php endforeach; ?>
    </div>

    <?php if (!$menu): ?>
      <div class="empty-state">Menuja do të përditësohet së shpejti.</div>
    <?php endif; ?>

    <?php foreach ($menu as $id => $category): ?>
      <section class="menu-category" id="cat-<?= $id ?>" data-category="cat-<?= $id ?>">
        <div class="category-title"><span class="category-number"><?= str_pad((string)$id, 2, '0', STR_PAD_LEFT) ?></span><h3><?= e($category['name']) ?></h3><span class="category-line"></span></div>
        <?php if (!$category['items']): ?>
          <p class="empty-category">Nuk ka artikuj në këtë kategori ende.</p>
        <?php else: ?>
          <div class="menu-grid">
            <?php foreach ($category['items'] as $index => $item): ?>
              <article class="menu-card">
                <div class="item-art art-<?= ($index % 6) + 1 ?>"><span><?= strtoupper(substr($item['name'], 0, 1)) ?></span><small>SHIJA</small></div>
                <div class="item-info">
                  <div class="item-name-row"><h4><?= e($item['name']) ?></h4><b>€<?= number_format((float)$item['price'], 2) ?></b></div>
                  <p><?= e($item['description']) ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
  </section>

  <section class="about-strip" id="about"><div class="about-symbol">✳</div><div><p class="eyebrow">MË SHUMË SE NJË MENU</p><h2>Shije të mira.<br><em>Kujtime edhe më të mira.</em></h2></div><p>Na pëlqen ushqimi i përgatitur me kujdes dhe mikpritja që të bën të ndihesh si në shtëpi.</p></section>
</main>
<footer id="contact"><a class="brand footer-brand" href="index.php"><span class="brand-mark">S</span><span>SHIJA<small>RESTORANT</small></span></a><p>Faleminderit që na vizitove.</p><span>© <?= date('Y') ?> Shija Restaurant</span></footer>
<script src="assets/js/script.js"></script>
</body>
</html>
