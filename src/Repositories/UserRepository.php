<?php

declare(strict_types=1);

/** Admin user management queries and mutations. */
final class UserRepository
{
    public const ROLES = [
        'customer' => 'ลูกค้า',
        'admin' => 'ผู้ดูแลระบบ',
    ];

    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return list<array<string, mixed>> Users with order summary, admins first then newest. */
    public function allForAdmin(string $keyword = ''): array
    {
        $where = [];
        $params = [];
        if ($keyword !== '') {
            $where[] = '(u.name LIKE ? OR u.email LIKE ? OR COALESCE(u.phone, \'\') LIKE ?)';
            $like = '%' . addcslashes($keyword, '%_\\') . '%';
            array_push($params, $like, $like, $like);
        }

        $sql = "SELECT u.id, u.name, u.email, COALESCE(u.phone, '') AS phone, u.role,
                       UNIX_TIMESTAMP(u.created_at) AS created,
                       COUNT(o.id) AS order_count,
                       COALESCE(SUM(CASE WHEN o.cancelled_at IS NULL AND o.confirmed_at IS NOT NULL THEN o.subtotal + o.delivery_fee ELSE 0 END), 0) AS total_spent
                FROM users u
                LEFT JOIN orders o ON o.user_id = u.id"
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . " GROUP BY u.id
                ORDER BY u.role = 'admin' DESC, u.id DESC";

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return array_map(static fn (array $row): array => [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'email' => (string) $row['email'],
            'phone' => (string) $row['phone'],
            'role' => (string) $row['role'],
            'created' => (int) $row['created'],
            'order_count' => (int) $row['order_count'],
            'total_spent' => round((float) $row['total_spent'], 2),
        ], $statement->fetchAll());
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            "SELECT u.id, u.name, u.email, COALESCE(u.phone, '') AS phone, u.role,
                    UNIX_TIMESTAMP(u.created_at) AS created,
                    COUNT(o.id) AS order_count
             FROM users u
             LEFT JOIN orders o ON o.user_id = u.id
             WHERE u.id = ?
             GROUP BY u.id"
        );
        $statement->execute([$id]);
        $row = $statement->fetch();
        if (!$row) {
            return null;
        }

        return [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'email' => (string) $row['email'],
            'phone' => (string) $row['phone'],
            'role' => (string) $row['role'],
            'created' => (int) $row['created'],
            'order_count' => (int) $row['order_count'],
        ];
    }

    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT 1 FROM users WHERE email = ?' . ($ignoreId !== null ? ' AND id <> ?' : '');
        $statement = $this->pdo->prepare($sql);
        $statement->execute($ignoreId !== null ? [$email, $ignoreId] : [$email]);

        return $statement->fetchColumn() !== false;
    }

    public function adminCount(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    }

    public function create(string $name, string $email, ?string $phone, string $role, #[\SensitiveParameter] string $password): int
    {
        $this->pdo->prepare(
            'INSERT INTO users (name, email, phone, role, password_hash) VALUES (?, ?, ?, ?, ?)'
        )->execute([
            $name,
            $email,
            $phone !== '' ? $phone : null,
            $role,
            password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $name, string $email, ?string $phone, string $role, #[\SensitiveParameter] ?string $newPassword = null): bool
    {
        $phoneValue = $phone !== '' ? $phone : null;
        if ($newPassword !== null && $newPassword !== '') {
            $statement = $this->pdo->prepare(
                'UPDATE users SET name = ?, email = ?, phone = ?, role = ?, password_hash = ? WHERE id = ?'
            );
            $statement->execute([
                $name,
                $email,
                $phoneValue,
                $role,
                password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]),
                $id,
            ]);
        } else {
            $statement = $this->pdo->prepare(
                'UPDATE users SET name = ?, email = ?, phone = ?, role = ? WHERE id = ?'
            );
            $statement->execute([$name, $email, $phoneValue, $role, $id]);
        }

        if (($_SESSION['user']['id'] ?? null) === $id) {
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['role'] = $role;
        }

        return $statement->rowCount() > 0 || $this->find($id) !== null;
    }

    /** @return 'ok'|'has_orders'|'not_found' */
    public function delete(int $id): string
    {
        $user = $this->find($id);
        if ($user === null) {
            return 'not_found';
        }
        if ($user['order_count'] > 0) {
            return 'has_orders';
        }

        try {
            $statement = $this->pdo->prepare('DELETE FROM users WHERE id = ?');
            $statement->execute([$id]);

            return $statement->rowCount() === 1 ? 'ok' : 'not_found';
        } catch (PDOException $error) {
            // 1451 = foreign key constraint fails (order created concurrently).
            if (($error->errorInfo[1] ?? null) === 1451) {
                return 'has_orders';
            }
            throw $error;
        }
    }
}
