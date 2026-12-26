<?php

declare(strict_types=1);

/** Saved delivery addresses belonging to a customer. */
final class AddressRepository
{
    public const MAX_PER_USER = 10;
    public const FIELDS = ['label', 'recipient', 'phone', 'house_no', 'building', 'street', 'subdistrict', 'district', 'province', 'postcode', 'delivery_note'];

    public function __construct(private readonly PDO $pdo)
    {
    }

    /** Formats address parts into one readable Thai line. */
    public static function format(array $address): string
    {
        return implode(' ', array_filter([
            $address['house_no'] ?? '',
            $address['building'] ?? '',
            $address['street'] ?? '',
            $address['subdistrict'] ?? '',
            $address['district'] ?? '',
            $address['province'] ?? '',
            $address['postcode'] ?? '',
        ], static fn (string $part): bool => $part !== ''));
    }

    /**
     * Reads and validates delivery fields from POST data.
     *
     * @return array{values: array<string, string>, errors: array<string, string>, phone: ?string}
     */
    public static function validate(bool $includeLabel = true): array
    {
        $rules = [
            'recipient' => [150, 'กรุณากรอกชื่อผู้รับ'],
            'phone' => [30, 'กรุณากรอกเบอร์โทรศัพท์'],
            'house_no' => [50, 'กรุณากรอกบ้านเลขที่'],
            'building' => [150, null],
            'street' => [150, null],
            'subdistrict' => [100, 'กรุณากรอกแขวงหรือตำบล'],
            'district' => [100, 'กรุณากรอกเขตหรืออำเภอ'],
            'province' => [100, 'กรุณากรอกจังหวัด'],
            'postcode' => [10, 'กรุณากรอกรหัสไปรษณีย์'],
            'delivery_note' => [200, null],
        ];
        if ($includeLabel) {
            $rules = ['label' => [50, null]] + $rules;
        }

        $values = [];
        $errors = [];
        foreach ($rules as $key => [$maxLength, $emptyMessage]) {
            $values[$key] = post_text($key, $maxLength);
            if ($values[$key] === '' && $emptyMessage !== null) {
                $errors[$key] = $emptyMessage;
            }
        }

        $phone = thai_phone($values['phone']);
        if (!isset($errors['phone']) && $phone === null) {
            $errors['phone'] = 'เบอร์โทรศัพท์ไม่ถูกต้อง เช่น 081 234 5678';
        }
        if (!isset($errors['postcode'])) {
            if (preg_match('/^\d{5}$/D', $values['postcode']) !== 1) {
                $errors['postcode'] = 'รหัสไปรษณีย์ต้องเป็นตัวเลข 5 หลัก';
            } elseif (!in_array($values['postcode'], restaurant()['delivery_postcodes'], true)) {
                $errors['postcode'] = 'ยังไม่จัดส่งไปที่รหัสไปรษณีย์ ' . $values['postcode'] . ' กรุณาใช้ที่อยู่ในพื้นที่จัดส่ง';
            }
        }

        return ['values' => $values, 'errors' => $errors, 'phone' => $phone];
    }

    /** @return list<array<string, mixed>> Default address first, then most recently updated. */
    public function allForUser(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, label, recipient, phone, house_no, building, street, subdistrict, district, province, postcode, delivery_note, is_default
             FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, updated_at DESC, id DESC'
        );
        $statement->execute([$userId]);

        return array_map(static fn (array $row): array => [
            'id' => (int) $row['id'],
            'is_default' => (bool) $row['is_default'],
        ] + $row, $statement->fetchAll());
    }

    /** @return array<string, mixed>|null */
    public function findForUser(int $userId, int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, label, recipient, phone, house_no, building, street, subdistrict, district, province, postcode, delivery_note, is_default
             FROM user_addresses WHERE user_id = ? AND id = ?'
        );
        $statement->execute([$userId, $id]);
        $row = $statement->fetch();
        if (!$row) {
            return null;
        }

        return [
            'id' => (int) $row['id'],
            'is_default' => (bool) $row['is_default'],
        ] + $row;
    }

    public function countForUser(int $userId): int
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM user_addresses WHERE user_id = ?');
        $statement->execute([$userId]);

        return (int) $statement->fetchColumn();
    }

    /** Creates an address. Returns null when the customer already reached MAX_PER_USER. */
    public function create(int $userId, array $data, bool $makeDefault = false): ?int
    {
        $this->pdo->beginTransaction();
        try {
            $count = $this->countForUser($userId);
            if ($count >= self::MAX_PER_USER) {
                $this->pdo->rollBack();

                return null;
            }
            if ($count === 0) {
                $makeDefault = true;
            }
            if ($makeDefault) {
                $this->pdo->prepare('UPDATE user_addresses SET is_default = FALSE WHERE user_id = ?')->execute([$userId]);
            }
            $columns = implode(', ', self::FIELDS);
            $placeholders = implode(', ', array_fill(0, count(self::FIELDS), '?'));
            $this->pdo->prepare("INSERT INTO user_addresses (user_id, $columns, is_default) VALUES (?, $placeholders, ?)")
                ->execute([
                    $userId,
                    ...array_map(static fn (string $field): string => (string) ($data[$field] ?? ''), self::FIELDS),
                    $makeDefault ? 1 : 0,
                ]);
            $id = (int) $this->pdo->lastInsertId();
            $this->pdo->commit();

            return $id;
        } catch (Throwable $error) {
            $this->pdo->rollBack();
            throw $error;
        }
    }

    /** Updates an existing address owned by the customer. */
    public function update(int $userId, int $id, array $data, bool $makeDefault = false): bool
    {
        $this->pdo->beginTransaction();
        try {
            $existing = $this->findForUser($userId, $id);
            if ($existing === null) {
                $this->pdo->rollBack();

                return false;
            }
            $isDefault = $makeDefault;
            if ($isDefault) {
                $this->pdo->prepare('UPDATE user_addresses SET is_default = FALSE WHERE user_id = ?')->execute([$userId]);
            } elseif ($existing['is_default'] && $this->countForUser($userId) === 1) {
                $isDefault = true;
            }

            $sets = implode(', ', array_map(static fn (string $field): string => "$field = ?", self::FIELDS));
            $this->pdo->prepare("UPDATE user_addresses SET $sets, is_default = ? WHERE user_id = ? AND id = ?")
                ->execute([
                    ...array_map(static fn (string $field): string => (string) ($data[$field] ?? ''), self::FIELDS),
                    $isDefault ? 1 : 0,
                    $userId,
                    $id,
                ]);

            // If this address was default and the user unchecked it, ensure another address stays default.
            if ($existing['is_default'] && !$isDefault) {
                $this->promoteLatestDefault($userId);
            }
            $this->pdo->commit();

            return true;
        } catch (Throwable $error) {
            $this->pdo->rollBack();
            throw $error;
        }
    }

    public function setDefault(int $userId, int $id): bool
    {
        $this->pdo->beginTransaction();
        try {
            if ($this->findForUser($userId, $id) === null) {
                $this->pdo->rollBack();

                return false;
            }
            $this->pdo->prepare('UPDATE user_addresses SET is_default = FALSE WHERE user_id = ?')->execute([$userId]);
            $this->pdo->prepare('UPDATE user_addresses SET is_default = TRUE WHERE user_id = ? AND id = ?')->execute([$userId, $id]);
            $this->pdo->commit();

            return true;
        } catch (Throwable $error) {
            $this->pdo->rollBack();
            throw $error;
        }
    }

    public function delete(int $userId, int $id): bool
    {
        $this->pdo->beginTransaction();
        try {
            $existing = $this->findForUser($userId, $id);
            if ($existing === null) {
                $this->pdo->rollBack();

                return false;
            }
            $this->pdo->prepare('DELETE FROM user_addresses WHERE user_id = ? AND id = ?')->execute([$userId, $id]);
            if ($existing['is_default']) {
                $this->promoteLatestDefault($userId);
            }
            $this->pdo->commit();

            return true;
        } catch (Throwable $error) {
            $this->pdo->rollBack();
            throw $error;
        }
    }

    /** Saves a checkout delivery address if under the limit and not an exact duplicate. */
    public function saveFromCheckout(int $userId, array $delivery): void
    {
        $existing = $this->allForUser($userId);
        if (count($existing) >= self::MAX_PER_USER) {
            return;
        }
        foreach ($existing as $row) {
            $same = true;
            foreach (OrderRepository::DELIVERY_FIELDS as $field) {
                if ((string) ($row[$field] ?? '') !== (string) ($delivery[$field] ?? '')) {
                    $same = false;
                    break;
                }
            }
            if ($same) {
                return;
            }
        }
        $this->create($userId, ['label' => ''] + $delivery, $existing === []);
    }

    private function promoteLatestDefault(int $userId): void
    {
        $statement = $this->pdo->prepare('SELECT id FROM user_addresses WHERE user_id = ? ORDER BY updated_at DESC, id DESC LIMIT 1');
        $statement->execute([$userId]);
        $nextId = $statement->fetchColumn();
        if ($nextId !== false) {
            $this->pdo->prepare('UPDATE user_addresses SET is_default = TRUE WHERE id = ?')->execute([(int) $nextId]);
        }
    }
}
