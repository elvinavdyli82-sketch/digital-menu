<?php
require_once __DIR__ . '/_init.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('ID e pavlefshme.'); }
$stmt = $pdo->prepare('SELECT * FROM menu_items WHERE id = :id');
$stmt->execute(['id' => $id]);
$item = $stmt->fetch();
if (!$item) { http_response_code(404); exit('Artikulli nuk u gjet.'); }
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $priceRaw = trim((string)($_POST['price'] ?? ''));
    if ($name === '' || !$categoryId || !is_numeric($priceRaw) || (float)$priceRaw < 0 || !in_array((int)$categoryId, array_column($categories, 'id'))) {
        $error = 'Kontrollo emrin, kategorinë dhe çmimin.';
    } else {
        $update = $pdo->prepare('UPDATE menu_items SET category_id=:category_id, name=:name, description=:description, price=:price WHERE id=:id');
        $update->execute(['category_id'=>$categoryId, 'name'=>$name, 'description'=>$description, 'price'=>number_format((float)$priceRaw, 2, '.', ''), 'id'=>$id]);
        flash('Artikulli u ndryshua me sukses.');
        header('Location: products.php'); exit;
    }
}
$value = fn(string $key) => $_POST[$key] ?? $item[$key];
?>
<!doctype html><html lang="sq"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ndrysho artikull — Shija</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body><?php require __DIR__ . '/_sidebar.php'; ?><main class="admin-main narrow"><div class="topbar"><div><p class="eyebrow">MENUJA / PËRDITËSIM</p><h1>Ndrysho artikull</h1></div><a class="button button-light" href="products.php">← Kthehu</a></div><?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><section class="form-panel"><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Emri i artikullit<input name="name" maxlength="150" required value="<?= e($value('name')) ?>"></label><label>Përshkrimi<textarea name="description" maxlength="500" rows="4"><?= e($value('description')) ?></textarea></label><div class="form-row"><label>Kategoria<select name="category_id" required><?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>" <?= (int)$value('category_id') === (int)$category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></label><label>Çmimi (€)<input type="number" name="price" min="0" step="0.01" required value="<?= e($value('price')) ?>"></label></div><button class="button">Ruaj ndryshimet →</button></form></section></main></body></html>
