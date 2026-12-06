<?php
require_once __DIR__ . '/_init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Metodë e palejuar.'); }
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM menu_items WHERE id = :id');
    $stmt->execute(['id' => $id]);
    flash($stmt->rowCount() ? 'Artikulli u fshi.' : 'Artikulli nuk u gjet.', $stmt->rowCount() ? 'success' : 'error');
}
header('Location: products.php');
exit;
