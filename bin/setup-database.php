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

// Safe additive migrations for databases created before admin features were added.
$hasColumn = $pdo->prepare(
    'SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?'
);
$hasColumn->execute([$database, 'users', 'role']);
if ((int) $hasColumn->fetchColumn() === 0) {
    $pdo->exec("ALTER TABLE users ADD COLUMN role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer' AFTER phone");
}
$hasColumn->execute([$database, 'orders', 'status_step']);
if ((int) $hasColumn->fetchColumn() === 0) {
    $pdo->exec('ALTER TABLE orders ADD COLUMN status_step TINYINT UNSIGNED NULL DEFAULT NULL AFTER confirmed_at');
    $pdo->exec('UPDATE orders SET status_step = 4 WHERE confirmed_at IS NOT NULL AND cancelled_at IS NULL AND confirmed_at <= NOW() - INTERVAL 8 MINUTE');
    $pdo->exec('UPDATE orders SET status_step = 0 WHERE confirmed_at IS NOT NULL AND cancelled_at IS NULL AND status_step IS NULL');
}

// The website reads everything, manages accounts (excluding role), saved addresses, menu items, and orders, and records failed logins.
foreach (['localhost', '127.0.0.1'] as $from) {
    $pdo->exec("CREATE USER IF NOT EXISTS '$user'@'$from'");
    $pdo->exec("ALTER USER '$user'@'$from' IDENTIFIED BY " . $pdo->quote($password));
    $pdo->exec("GRANT SELECT ON `$database`.* TO '$user'@'$from'");
    $pdo->exec("GRANT INSERT, UPDATE (name, email, phone, role, password_hash), DELETE ON `$database`.users TO '$user'@'$from'");
    $pdo->exec("GRANT INSERT, UPDATE, DELETE ON `$database`.user_addresses TO '$user'@'$from'");
    $pdo->exec("GRANT INSERT, UPDATE, DELETE ON `$database`.menu_items TO '$user'@'$from'");
    $pdo->exec("GRANT INSERT, DELETE ON `$database`.login_attempts TO '$user'@'$from'");
    $pdo->exec("GRANT INSERT ON `$database`.order_items TO '$user'@'$from'");
    $pdo->exec("GRANT INSERT, UPDATE (status_step, payment_failed, qr_expires_at, paid_at, confirmed_at, cancelled_at) ON `$database`.orders TO '$user'@'$from'");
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
