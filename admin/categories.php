<?php
require_once __DIR__ . '/_init.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');
    $name = trim((string)($_POST['name'] ?? ''));
    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Emri i kategorisë është i detyrueshëm (maksimum 100 karaktere).';
    } elseif ($action === 'add') {
        try {
            $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
            $stmt->execute(['name' => $name]);
            flash('Kategoria u shtua.');
            header('Location: categories.php'); exit;
        } catch (PDOException $ex) { $error = 'Kjo kategori mund të ekzistojë tashmë.'; }
    } elseif ($action === 'rename') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) { $error = 'Kategoria nuk është valide.'; }
        else {
            try {
                $stmt = $pdo->prepare('UPDATE categories SET name=:name WHERE id=:id');
                $stmt->execute(['name'=>$name, 'id'=>$id]);
                flash('Kategoria u përditësua.');
                header('Location: categories.php'); exit;
            } catch (PDOException $ex) { $error = 'Ky emër kategorie përdoret tashmë.'; }
        }
    }
}
$categories = $pdo->query('SELECT c.id, c.name, COUNT(mi.id) AS item_count FROM categories c LEFT JOIN menu_items mi ON mi.category_id=c.id GROUP BY c.id, c.name ORDER BY c.name')->fetchAll();
?>
<!doctype html><html lang="sq"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Kategoritë — Shija</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body><?php require __DIR__ . '/_sidebar.php'; ?><main class="admin-main"><div class="topbar"><div><p class="eyebrow">ORGANIZIMI</p><h1>Kategoritë</h1></div></div><?php show_flash(); ?><?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><section class="form-panel category-add"><h2>Shto kategori të re</h2><form method="post" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add"><input name="name" placeholder="p.sh. Sallata" maxlength="100" required><button class="button">+ Shto</button></form></section><section class="category-list"><?php foreach ($categories as $category): ?><article class="category-row"><div><strong><?= e($category['name']) ?></strong><small><?= (int)$category['item_count'] ?> artikuj</small></div><form method="post" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="rename"><input type="hidden" name="id" value="<?= (int)$category['id'] ?>"><input name="name" value="<?= e($category['name']) ?>" maxlength="100" required><button class="button button-light">Ndrysho emrin</button></form></article><?php endforeach; ?></section></main></body></html>
