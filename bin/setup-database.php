<?php

declare(strict_types=1);

/**
 * Creates the database, a least-privilege user for the website, and config/local.php.
 * Usage: DB_ADMIN_PASSWORD='...' php bin/setup-database.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = (int) (getenv('DB_PORT') ?: 3307);
$admin = getenv('DB_ADMIN_USER') ?: 'root';
$adminPassword = (string) getenv('DB_ADMIN_PASSWORD');
$database = 'marchkichi';
$user = 'marchkichi_app';
$configFile = $root . '/config/local.php';

$pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $admin, $adminPassword, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

// Reuse the password when the site is already configured, so a second run does not break it.
$existing = is_file($configFile) ? require $configFile : [];
$password = $existing['db']['password'] ?? bin2hex(random_bytes(24));

$pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci");
$pdo->exec("USE `$database`");

foreach (['schema.sql', 'seed.sql'] as $file) {
    $pdo->exec((string) file_get_contents("$root/database/$file"));
}

// The website reads everything, adds accounts, and records failed logins. Extend these grants when orders are added.
foreach (['localhost', '127.0.0.1'] as $from) {
    $pdo->exec("CREATE USER IF NOT EXISTS '$user'@'$from'");
    $pdo->exec("ALTER USER '$user'@'$from' IDENTIFIED BY " . $pdo->quote($password));
    $pdo->exec("GRANT SELECT ON `$database`.* TO '$user'@'$from'");
    $pdo->exec("GRANT INSERT ON `$database`.users TO '$user'@'$from'");
    $pdo->exec("GRANT INSERT, DELETE ON `$database`.login_attempts TO '$user'@'$from'");
}

$config = ['db' => [
    'host' => $host,
    'port' => $port,
    'name' => $database,
    'user' => $user,
    'password' => $password,
]];

umask(0077);
file_put_contents($configFile, "<?php\n\nreturn " . var_export($config, true) . ";\n");

$count = $pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();
echo "Database ready: $count menu items. Settings saved to config/local.php\n";
