<?php

declare(strict_types=1);

/**
 * Creates a customer account from the terminal. Customers can also register at /register.
 * Usage: php bin/create-user.php "ชื่อ นามสกุล" name@example.com
 * The password is asked for, or read from the USER_PASSWORD environment variable.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/src/Core/Database.php';

$name = trim($argv[1] ?? '');
$email = trim($argv[2] ?? '');
if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    exit("Usage: php bin/create-user.php \"ชื่อ นามสกุล\" name@example.com\n");
}

$password = getenv('USER_PASSWORD');
if ($password === false) {
    echo 'Password (at least 8 characters, hidden while typing): ';
    shell_exec('stty -echo < /dev/tty');
    $password = rtrim((string) fgets(STDIN), "\r\n");
    shell_exec('stty echo < /dev/tty');
    echo "\n";
}
if (mb_strlen($password) < 8 || strlen($password) > 72) {
    fwrite(STDERR, "The password must have at least 8 characters and at most 72 bytes.\n");
    exit(1);
}

try {
    Database::connection()
        ->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)')
        ->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])]);
} catch (PDOException $error) {
    fwrite(STDERR, $error->getCode() === '23000' ? "This email already has an account.\n" : $error->getMessage() . "\n");
    exit(1);
}
echo "Account created for $email\n";
