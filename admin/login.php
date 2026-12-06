<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Emri i përdoruesit ose fjalëkalimi nuk është i saktë.';
}
?>
<!doctype html><html lang="sq"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Hyrje — Shija Admin</title><link rel="stylesheet" href="../assets/css/admin.css"></head>
<body class="login-body"><main class="login-card"><a class="admin-brand" href="../index.php">SHIJA <span>/ ADMIN</span></a><p class="eyebrow">MIRË SE U KTHEVE</p><h1>Hyr në panel.</h1><p class="muted">Menaxho menunë e restorantit nga një vend.</p>
<?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Emri i përdoruesit<input name="username" required autocomplete="username"></label><label>Fjalëkalimi<input type="password" name="password" required autocomplete="current-password"></label><button class="button full">Hyr në panel →</button></form><a class="back-link" href="../index.php">← Kthehu te menuja</a></main></body></html>
