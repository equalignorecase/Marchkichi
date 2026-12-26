<?php

declare(strict_types=1);

/**
 * Creates an admin account or promotes an existing account to admin.
 * Uses DB_ADMIN_* because the web database user intentionally cannot change users.role.
 *
 * Usage:
 *   DB_ADMIN_PASSWORD='...' php bin/create-admin.php "ชื่อ แอดมิน" admin@example.com
 *   DB_ADMIN_PASSWORD='...' php bin/create-admin.php --promote existing@example.com
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = (int) (getenv('DB_PORT') ?: 3307);
$admin = getenv('DB_ADMIN_USER') ?: 'root';
$adminPassword = (string) getenv('DB_ADMIN_PASSWORD');
$database = 'marchkichi';

$promote = ($argv[1] ?? '') === '--promote';
if ($promote) {
    $email = trim($argv[2] ?? '');
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        exit("Usage: DB_ADMIN_PASSWORD='...' php bin/create-admin.php --promote existing@example.com\n");
    }
} else {
    $name = trim($argv[1] ?? '');
    $email = trim($argv[2] ?? '');
    if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        exit("Usage: DB_ADMIN_PASSWORD='...' php bin/create-admin.php \"ชื่อ แอดมิน\" admin@example.com\n   or: DB_ADMIN_PASSWORD='...' php bin/create-admin.php --promote existing@example.com\n");
    }
}

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4", $admin, $adminPassword, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

if ($promote) {
    $statement = $pdo->prepare("UPDATE users SET role = 'admin' WHERE email = ?");
    $statement->execute([$email]);
    $check = $pdo->prepare('SELECT id, role FROM users WHERE email = ?');
    $check->execute([$email]);
    $row = $check->fetch();
    if (!$row) {
        fwrite(STDERR, "No account found for $email\n");
        exit(1);
    }
    echo "Account $email is now admin.\n";
    exit(0);
}

$password = getenv('USER_PASSWORD');
if ($password === false) {
    echo 'Password (at least 8 characters, hidden while typing): ';
    shell_exec('stty -echo < /dev/tty');
    $password = rtrim((string) fgets(STDIN), "\r\n");
    shell_exec('stty echo < /dev/tty');
    echo "\n";
}
if (mb_strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
    fwrite(STDERR, "The password must have at least 8 characters and at most 72 bytes.\n");
    exit(1);
}

try {
    $pdo->prepare("INSERT INTO users (name, email, role, password_hash) VALUES (?, ?, 'admin', ?)")
        ->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])]);
} catch (PDOException $error) {
    if (($error->errorInfo[1] ?? null) === 1062) {
        fwrite(STDERR, "This email already has an account. Run with --promote $email to grant admin access.\n");
        exit(1);
    }
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}

echo "Admin account created for $email\n";
