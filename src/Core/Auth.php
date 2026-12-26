<?php

declare(strict_types=1);

/** Customer login, kept in the session as ['id' => ..., 'name' => ...]. */
final class Auth
{
    public const MAX_FAILURES = 5;
    public const LOCK_MINUTES = 15;

    // Verified when the email is unknown, so response time does not reveal which emails have accounts.
    private const DUMMY_HASH = '$2y$12$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';

    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return array{id: int, name: string, role?: string}|null */
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return ($_SESSION['user']['role'] ?? 'customer') === 'admin';
    }

    /** Counts recent failures for this email from this address. */
    public function isLocked(string $email, string $ip): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM login_attempts
             WHERE attempt_key = ? AND attempted_at > NOW() - INTERVAL ' . self::LOCK_MINUTES . ' MINUTE'
        );
        $statement->execute([self::attemptKey($email, $ip)]);

        return (int) $statement->fetchColumn() >= self::MAX_FAILURES;
    }

    public function attempt(string $email, #[\SensitiveParameter] string $password, string $ip): bool
    {
        $statement = $this->pdo->prepare('SELECT id, name, role, password_hash FROM users WHERE email = ?');
        $statement->execute([$email]);
        $user = $statement->fetch() ?: null;
        $key = self::attemptKey($email, $ip);

        if (!password_verify($password, $user['password_hash'] ?? self::DUMMY_HASH) || $user === null) {
            $this->pdo->exec('DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL ' . self::LOCK_MINUTES . ' MINUTE');
            $this->pdo->prepare('INSERT INTO login_attempts (attempt_key) VALUES (?)')->execute([$key]);

            return false;
        }

        $this->pdo->prepare('DELETE FROM login_attempts WHERE attempt_key = ?')->execute([$key]);
        self::logIn((int) $user['id'], $user['name'], (string) ($user['role'] ?? 'customer'));

        return true;
    }

    /**
     * Authenticates an admin account for /admin/login.
     *
     * @return 'ok'|'invalid'|'forbidden'
     */
    public function attemptAdmin(string $email, #[\SensitiveParameter] string $password, string $ip): string
    {
        $statement = $this->pdo->prepare('SELECT id, name, role, password_hash FROM users WHERE email = ?');
        $statement->execute([$email]);
        $user = $statement->fetch() ?: null;
        $key = self::attemptKey($email, $ip);

        if (!password_verify($password, $user['password_hash'] ?? self::DUMMY_HASH) || $user === null) {
            $this->pdo->exec('DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL ' . self::LOCK_MINUTES . ' MINUTE');
            $this->pdo->prepare('INSERT INTO login_attempts (attempt_key) VALUES (?)')->execute([$key]);

            return 'invalid';
        }

        $this->pdo->prepare('DELETE FROM login_attempts WHERE attempt_key = ?')->execute([$key]);
        if (($user['role'] ?? 'customer') !== 'admin') {
            return 'forbidden';
        }

        self::logIn((int) $user['id'], $user['name'], 'admin');

        return 'ok';
    }

    /** Re-checks the database so a demoted or deleted admin loses access immediately. */
    public function verifyAdmin(int $userId): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
        $statement->execute([$userId]);
        $row = $statement->fetch();
        if (!$row) {
            self::logout();

            return null;
        }
        $role = (string) ($row['role'] ?? 'customer');
        if (($_SESSION['user']['id'] ?? null) === $userId) {
            $_SESSION['user']['name'] = (string) $row['name'];
            $_SESSION['user']['role'] = $role;
        }
        if ($role !== 'admin') {
            return null;
        }

        return [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'email' => (string) $row['email'],
            'role' => 'admin',
        ];
    }

    /** Creates the account and logs in. Returns false when the email already has an account. */
    public function register(string $name, string $email, string $phone, #[\SensitiveParameter] string $password): bool
    {
        try {
            $this->pdo->prepare('INSERT INTO users (name, email, phone, password_hash) VALUES (?, ?, ?, ?)')
                ->execute([$name, $email, $phone, password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])]);
        } catch (PDOException $error) {
            // 1062 is MySQL's duplicate key error, and email is the only unique value here.
            if (($error->errorInfo[1] ?? null) === 1062) {
                return false;
            }
            throw $error;
        }
        self::logIn((int) $this->pdo->lastInsertId(), $name);

        return true;
    }

    /** @return array{id: int, name: string, email: string, phone: string, created: int}|null */
    public function findProfile(int $userId): ?array
    {
        $statement = $this->pdo->prepare(
            "SELECT id, name, email, COALESCE(phone, '') AS phone, UNIX_TIMESTAMP(created_at) AS created FROM users WHERE id = ?"
        );
        $statement->execute([$userId]);
        $row = $statement->fetch();
        if (!$row) {
            return null;
        }

        return [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'email' => (string) $row['email'],
            'phone' => (string) $row['phone'],
            'created' => (int) $row['created'],
        ];
    }

    public function updateProfile(int $userId, string $name, string $phone): void
    {
        $this->pdo->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?')
            ->execute([$name, $phone, $userId]);
        if (($_SESSION['user']['id'] ?? null) === $userId) {
            $_SESSION['user']['name'] = $name;
        }
    }

    /** Returns false when the current password does not match. */
    public function changePassword(int $userId, #[\SensitiveParameter] string $currentPassword, #[\SensitiveParameter] string $newPassword): bool
    {
        $statement = $this->pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
        $statement->execute([$userId]);
        $hash = $statement->fetchColumn();
        if (!is_string($hash) || !password_verify($currentPassword, $hash)) {
            return false;
        }

        $this->pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]), $userId]);
        session_regenerate_id(true);
        unset($_SESSION['csrf']);

        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['user'], $_SESSION['csrf']);
        session_regenerate_id(true);
    }

    private static function logIn(int $id, string $name, string $role = 'customer'): void
    {
        // A new session ID and form token stop anyone who knew the old ones. The cart stays.
        session_regenerate_id(true);
        unset($_SESSION['csrf']);
        $_SESSION['user'] = ['id' => $id, 'name' => $name, 'role' => $role];
    }

    private static function attemptKey(string $email, string $ip): string
    {
        return hash('sha256', strtolower($email) . '|' . $ip);
    }
}
