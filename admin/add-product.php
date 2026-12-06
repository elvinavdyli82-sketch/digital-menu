<?php
require_once __DIR__ . '/_init.php';
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $priceRaw = trim((string)($_POST['price'] ?? ''));
    if ($name === '' || !$categoryId || !is_numeric($priceRaw) || (float)$priceRaw < 0 || !in_array((int)$categoryId, array_column($categories, 'id'))) {
        $error = 'Kontrollo emrin, kategorinë dhe çmimin. Çmimi nuk mund të jetë negativ.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO menu_items (category_id, name, description, price) VALUES (:category_id, :name, :description, :price)');
        $stmt->execute(['category_id' => $categoryId, 'name' => $name, 'description' => $description, 'price' => number_format((float)$priceRaw, 2, '.', '')]);
        flash('Artikulli u shtua me sukses.');
        header('Location: products.php'); exit;
    }
}
?>
<!doctype html><html lang="sq"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Shto artikull — Shija</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body><?php require __DIR__ . '/_sidebar.php'; ?><main class="admin-main narrow"><div class="topbar"><div><p class="eyebrow">MENUJA / ARTIKULL I RI</p><h1>Shto artikull</h1></div><a class="button button-light" href="products.php">← Kthehu</a></div><?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><section class="form-panel"><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Emri i artikullit<input name="name" maxlength="150" required value="<?= e($_POST['name'] ?? '') ?>"></label><label>Përshkrimi<textarea name="description" maxlength="500" rows="4"><?= e($_POST['description'] ?? '') ?></textarea></label><div class="form-row"><label>Kategoria<select name="category_id" required><option value="">Zgjedh kategorinë</option><?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>"><?= e($category['name']) ?></option><?php endforeach; ?></select></label><label>Çmimi (€)<input type="number" name="price" min="0" step="0.01" required value="<?= e($_POST['price'] ?? '') ?>"></label></div><button class="button">Ruaj artikullin →</button></form></section></main></body></html>
