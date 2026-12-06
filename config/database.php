<?php
declare(strict_types=1);

$configFile = __DIR__ . '/../config.local.php';
if (is_file($configFile)) {
    $config = require $configFile;
} else {
    $config = [
        'host' => '127.0.0.1',
        'database' =>'digital-menu',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ];
}

$host = $config['host'] ?? '127.0.0.1';
$db   = $config['database'] ?? 'elvin-php';
$user = $config['username'] ?? 'root';
$pass = $config['password'] ?? '';
$charset = $config['charset'] ?? 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Nuk mund të lidhemi me databazën. Kontrollo config.local.php dhe sigurohu që databaza elvin-php është importuar.');
}
