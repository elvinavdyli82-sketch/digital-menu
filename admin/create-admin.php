<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

// Përdore vetëm një herë lokalisht. Fshije këtë file pasi të krijosh adminin.
$count = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$message = '';
if ($count > 0) {
    $message = 'Ekziston tashmë një llogari admini. Fshije këtë file nga projekti.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($username === '' || strlen($password) < 8) {
        $message = 'Plotëso emrin dhe përdor fjalëkalim me së paku 8 karaktere.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (:username, :hash)');
        $stmt->execute(['username' => $username, 'hash' => password_hash($password, PASSWORD_DEFAULT)]);
        $message = 'Admini u krijua. TANI FSHIJE admin/create-admin.php dhe hyr në login.';
    }
}
?>
<!doctype html><html lang="sq"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Krijo admin</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="login-body"><main class="login-card"><h1>Krijo adminin e parë</h1><p class="muted">Kjo faqe duhet të përdoret vetëm një herë.</p><?php if ($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?><?php if ($count === 0): ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Username<input name="username" required></label><label>Password (minimum 8 karaktere)<input type="password" name="password" minlength="8" required></label><button class="button full">Krijo admin</button></form><?php endif; ?></main></body></html>
