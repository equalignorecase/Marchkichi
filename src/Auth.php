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

    /** @return array{id: int, name: string}|null */
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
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
        $statement = $this->pdo->prepare('SELECT id, name, password_hash FROM users WHERE email = ?');
        $statement->execute([$email]);
        $user = $statement->fetch() ?: null;
        $key = self::attemptKey($email, $ip);

        if (!password_verify($password, $user['password_hash'] ?? self::DUMMY_HASH) || $user === null) {
            $this->pdo->exec('DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL ' . self::LOCK_MINUTES . ' MINUTE');
            $this->pdo->prepare('INSERT INTO login_attempts (attempt_key) VALUES (?)')->execute([$key]);

            return false;
        }

        $this->pdo->prepare('DELETE FROM login_attempts WHERE attempt_key = ?')->execute([$key]);
        self::logIn((int) $user['id'], $user['name']);

        return true;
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

    public static function logout(): void
    {
        unset($_SESSION['user'], $_SESSION['csrf']);
        session_regenerate_id(true);
    }

    private static function logIn(int $id, string $name): void
    {
        // A new session ID and form token stop anyone who knew the old ones. The cart stays.
        session_regenerate_id(true);
        unset($_SESSION['csrf']);
        $_SESSION['user'] = ['id' => $id, 'name' => $name];
    }

    private static function attemptKey(string $email, string $ip): string
    {
        return hash('sha256', strtolower($email) . '|' . $ip);
    }
}
