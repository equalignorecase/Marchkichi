<?php

declare(strict_types=1);

/** Orders and their simulated payment and delivery. Nothing here charges money or contacts a courier. */
final class OrderRepository
{
    public const STATUSES = ['ได้รับคำสั่งซื้อแล้ว', 'กำลังเตรียมอาหาร', 'อาหารพร้อมจัดส่ง', 'กำลังจัดส่ง', 'จัดส่งสำเร็จ'];
    public const PAYMENT_METHODS = ['promptpay' => 'พร้อมเพย์', 'cod' => 'เงินสดปลายทาง'];
    public const DELIVERY_FIELDS = ['recipient', 'phone', 'house_no', 'building', 'street', 'subdistrict', 'district', 'province', 'postcode', 'delivery_note'];

    // How long "กำลังตรวจสอบการชำระเงิน" shows before a simulated payment goes through.
    public const CHECKING_SECONDS = 3;

    // No 0, O, 1, I or L, which are easy to confuse when read aloud.
    private const REFERENCE_CHARACTERS = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

    // Times leave MySQL as Unix time, so its time zone setting does not matter.
    private const SELECT = 'SELECT o.*, UNIX_TIMESTAMP(placed_at) AS placed, UNIX_TIMESTAMP(qr_expires_at) AS qr_expires,
        UNIX_TIMESTAMP(paid_at) AS paid, UNIX_TIMESTAMP(confirmed_at) AS confirmed, UNIX_TIMESTAMP() AS current FROM orders o';

    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * Saves the order and returns its reference.
     *
     * @param array<string, string> $delivery Values for DELIVERY_FIELDS.
     * @param list<array{item: array<string, mixed>, quantity: int, note: string, total: float}> $lines
     */
    public function create(int $userId, string $token, array $delivery, string $paymentMethod, array $lines, float $subtotal, float $deliveryFee): string
    {
        $columns = self::DELIVERY_FIELDS;
        $insertOrder = $this->pdo->prepare(
            'INSERT INTO orders (reference, user_id, checkout_token, subtotal, delivery_fee, payment_method, confirmed_at, status_step, qr_expires_at, ' . implode(', ', $columns) . ")
             VALUES (?, ?, ?, ?, ?, ?, IF(? = 'cod', NOW(), NULL), IF(? = 'cod', 0, NULL), IF(? = 'promptpay', NOW() + INTERVAL ? MINUTE, NULL), " . implode(', ', array_fill(0, count($columns), '?')) . ')'
        );
        $insertItem = $this->pdo->prepare(
            'INSERT INTO order_items (order_id, menu_item_id, name_th, image, unit_price, quantity, note) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        $this->pdo->beginTransaction();
        try {
            $reference = $this->unusedReference();
            $insertOrder->execute([
                $reference, $userId, $token, $subtotal, $deliveryFee, $paymentMethod, $paymentMethod, $paymentMethod, $paymentMethod, restaurant()['qr_minutes'],
                ...array_map(static fn (string $column): string => $delivery[$column], $columns),
            ]);
            $orderId = (int) $this->pdo->lastInsertId();
            foreach ($lines as $line) {
                $item = $line['item'];
                $unitPrice = $line['unit_price'] ?? $item['price'];
                $insertItem->execute([$orderId, $item['id'], $item['name_th'], $item['image'], $unitPrice, $line['quantity'], $line['note']]);
            }
            $this->pdo->commit();
        } catch (Throwable $error) {
            $this->pdo->rollBack();
            throw $error;
        }

        return $reference;
    }

    /** Reference of the order already made from this checkout form. */
    public function referenceForToken(int $userId, string $token): ?string
    {
        $statement = $this->pdo->prepare('SELECT reference FROM orders WHERE user_id = ? AND checkout_token = ?');
        $statement->execute([$userId, $token]);

        return $statement->fetchColumn() ?: null;
    }

    /** @return array<string, mixed>|null The order with its state and lines, only when it belongs to this customer. */
    public function find(int $userId, string $reference): ?array
    {
        $statement = $this->pdo->prepare(self::SELECT . ' WHERE user_id = ? AND reference = ?');
        $statement->execute([$userId, $reference]);

        return $this->complete($statement->fetchAll())[0] ?? null;
    }

    /** @return list<array<string, mixed>> The customer's latest orders, newest first. */
    public function latest(int $userId, int $limit = 50): array
    {
        $statement = $this->pdo->prepare(self::SELECT . ' WHERE user_id = ? ORDER BY id DESC LIMIT ' . $limit);
        $statement->execute([$userId]);

        return $this->complete($statement->fetchAll());
    }

    /** @return array<string, string> Delivery details to start the checkout form with: the last order's, or the account's name and phone. */
    public function deliveryDefaults(int $userId): array
    {
        $statement = $this->pdo->prepare('SELECT ' . implode(', ', self::DELIVERY_FIELDS) . ' FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 1');
        $statement->execute([$userId]);
        $last = $statement->fetch();
        if ($last) {
            return $last;
        }
        $statement = $this->pdo->prepare("SELECT name AS recipient, COALESCE(phone, '') AS phone FROM users WHERE id = ?");
        $statement->execute([$userId]);

        return ($statement->fetch() ?: []) + array_fill_keys(self::DELIVERY_FIELDS, '');
    }

    /** Simulates a PromptPay payment that goes through after a short check. */
    public function pay(int $orderId): void
    {
        $this->pdo->prepare(
            'UPDATE orders SET paid_at = NOW() + INTERVAL ' . self::CHECKING_SECONDS . ' SECOND, confirmed_at = NOW() + INTERVAL ' . self::CHECKING_SECONDS . " SECOND, status_step = 0
             WHERE id = ? AND payment_method = 'promptpay' AND paid_at IS NULL AND cancelled_at IS NULL AND NOT payment_failed AND qr_expires_at > NOW()"
        )->execute([$orderId]);
    }

    /** Simulates a PromptPay payment that does not go through. */
    public function failPayment(int $orderId): void
    {
        $this->pdo->prepare(
            "UPDATE orders SET payment_failed = TRUE
             WHERE id = ? AND payment_method = 'promptpay' AND paid_at IS NULL AND cancelled_at IS NULL AND qr_expires_at > NOW()"
        )->execute([$orderId]);
    }

    /** Gives a new QR code after a failed payment or an expired code. */
    public function retryPayment(int $orderId): void
    {
        $this->pdo->prepare(
            "UPDATE orders SET payment_failed = FALSE, qr_expires_at = NOW() + INTERVAL ? MINUTE
             WHERE id = ? AND payment_method = 'promptpay' AND paid_at IS NULL AND cancelled_at IS NULL AND (payment_failed OR qr_expires_at <= NOW())"
        )->execute([restaurant()['qr_minutes'], $orderId]);
    }

    /** Returns false when the kitchen has already started. */
    public function cancel(int $orderId): bool
    {
        $auto = (bool) (restaurant()['auto_order_status'] ?? false);
        if ($auto) {
            $statement = $this->pdo->prepare(
                'UPDATE orders SET cancelled_at = NOW()
                 WHERE id = ? AND cancelled_at IS NULL AND COALESCE(status_step, 0) = 0
                   AND (confirmed_at IS NULL OR confirmed_at > NOW() - INTERVAL ? MINUTE)'
            );
            $statement->execute([$orderId, restaurant()['order_minutes'][1]]);
        } else {
            $statement = $this->pdo->prepare(
                'UPDATE orders SET cancelled_at = NOW()
                 WHERE id = ? AND cancelled_at IS NULL AND COALESCE(status_step, 0) = 0'
            );
            $statement->execute([$orderId]);
        }

        return $statement->rowCount() === 1;
    }

    /** @return list<array<string, mixed>> All orders across customers for admin, newest first. */
    public function allForAdmin(?string $filter = null, string $keyword = '', int $limit = 100): array
    {
        $where = [];
        $params = [];
        if ($keyword !== '') {
            $where[] = '(o.reference LIKE ? OR o.recipient LIKE ? OR o.phone LIKE ? OR u.email LIKE ?)';
            $like = '%' . addcslashes($keyword, '%_\\') . '%';
            array_push($params, $like, $like, $like, $like);
        }
        $sql = 'SELECT o.*, u.name AS customer_name, u.email AS customer_email,
                       UNIX_TIMESTAMP(o.placed_at) AS placed, UNIX_TIMESTAMP(o.qr_expires_at) AS qr_expires,
                       UNIX_TIMESTAMP(o.paid_at) AS paid, UNIX_TIMESTAMP(o.confirmed_at) AS confirmed, UNIX_TIMESTAMP() AS current
                FROM orders o JOIN users u ON u.id = o.user_id'
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY o.id DESC LIMIT ' . $limit;
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);
        $orders = $this->complete($statement->fetchAll());

        if ($filter === null || $filter === '' || $filter === 'all') {
            return $orders;
        }

        return array_values(array_filter($orders, static fn (array $order): bool => match ($filter) {
            'pending' => in_array($order['state'], ['unpaid', 'failed', 'expired', 'checking'], true),
            'active' => $order['state'] === 'active',
            'delivered' => $order['state'] === 'delivered',
            'cancelled' => $order['state'] === 'cancelled',
            default => true,
        }));
    }

    /** @return array<string, mixed>|null Any order by reference for admin view. */
    public function findAny(string $reference): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT o.*, u.name AS customer_name, u.email AS customer_email,
                    UNIX_TIMESTAMP(o.placed_at) AS placed, UNIX_TIMESTAMP(o.qr_expires_at) AS qr_expires,
                    UNIX_TIMESTAMP(o.paid_at) AS paid, UNIX_TIMESTAMP(o.confirmed_at) AS confirmed, UNIX_TIMESTAMP() AS current
             FROM orders o JOIN users u ON u.id = o.user_id WHERE o.reference = ?'
        );
        $statement->execute([$reference]);

        return $this->complete($statement->fetchAll())[0] ?? null;
    }

    /** Sets the order status step (0..4) from admin. */
    public function updateStatusStep(int $orderId, int $step): bool
    {
        $lastStep = count(self::STATUSES) - 1;
        if ($step < 0 || $step > $lastStep) {
            return false;
        }
        $statement = $this->pdo->prepare(
            'UPDATE orders
             SET status_step = ?, confirmed_at = COALESCE(confirmed_at, NOW())
             WHERE id = ? AND cancelled_at IS NULL AND (confirmed_at IS NOT NULL OR payment_method = \'cod\')'
        );
        $statement->execute([$step, $orderId]);

        return $statement->rowCount() === 1;
    }

    /** Confirms PromptPay payment immediately from admin. */
    public function markPaidByAdmin(int $orderId): bool
    {
        $statement = $this->pdo->prepare(
            "UPDATE orders
             SET paid_at = COALESCE(paid_at, NOW()), confirmed_at = COALESCE(confirmed_at, NOW()), payment_failed = FALSE, status_step = COALESCE(status_step, 0)
             WHERE id = ? AND payment_method = 'promptpay' AND cancelled_at IS NULL AND confirmed_at IS NULL"
        );
        $statement->execute([$orderId]);

        return $statement->rowCount() === 1;
    }

    /** Cancels any non-delivered order from admin. */
    public function cancelByAdmin(int $orderId): bool
    {
        $lastStep = count(self::STATUSES) - 1;
        $statement = $this->pdo->prepare(
            'UPDATE orders SET cancelled_at = NOW()
             WHERE id = ? AND cancelled_at IS NULL AND (status_step IS NULL OR status_step < ?)'
        );
        $statement->execute([$orderId, $lastStep]);

        return $statement->rowCount() === 1;
    }

    /**
     * Adds the lines and the state worked out from the time.
     *
     * @param list<array<string, mixed>> $orders
     * @return list<array<string, mixed>>
     */
    private function complete(array $orders): array
    {
        if ($orders === []) {
            return [];
        }
        $statement = $this->pdo->prepare(
            'SELECT * FROM order_items WHERE order_id IN (' . implode(',', array_fill(0, count($orders), '?')) . ') ORDER BY id'
        );
        $statement->execute(array_column($orders, 'id'));
        $lines = [];
        foreach ($statement->fetchAll() as $item) {
            // The same shape as Cart::lines(), so both use the same templates.
            $lines[$item['order_id']][] = [
                'item' => ['name_th' => $item['name_th'], 'image' => $item['image'], 'price' => $item['unit_price']],
                'quantity' => (int) $item['quantity'],
                'note' => $item['note'],
                'total' => round((float) $item['unit_price'] * $item['quantity'], 2),
            ];
        }

        return array_map(static fn (array $order): array => self::withState($order) + ['lines' => $lines[$order['id']] ?? []], $orders);
    }

    /**
     * state: cancelled, unpaid, failed, expired, checking, active or delivered.
     * step: position in STATUSES, or null before the restaurant accepts the order.
     */
    private static function withState(array $order): array
    {
        $shop = restaurant();
        $minutes = $shop['order_minutes'];
        $auto = (bool) ($shop['auto_order_status'] ?? false);
        $now = $order['current'];
        $confirmed = $order['confirmed'];
        $lastStep = count(self::STATUSES) - 1;
        $step = null;
        $times = [];
        $nextIn = null;

        if ($confirmed !== null && $confirmed <= $now) {
            $times = array_map(static fn (int $minute): int => $confirmed + $minute * 60, $minutes);
            $manualStep = isset($order['status_step']) && $order['status_step'] !== null
                ? min($lastStep, max(0, (int) $order['status_step']))
                : 0;
            if ($auto) {
                $timedStep = count(array_filter($times, static fn (int $time): bool => $time <= $now)) - 1;
                $step = max($timedStep, $manualStep);
                $nextIn = $step < $lastStep ? max(1, $times[$step + 1] - $now) : null;
            } else {
                $step = $manualStep;
                $nextIn = $step < $lastStep ? 15 : null;
            }
        }

        $state = match (true) {
            $order['cancelled_at'] !== null => 'cancelled',
            $step === $lastStep => 'delivered',
            $step !== null => 'active',
            $order['paid'] !== null => 'checking',
            (bool) $order['payment_failed'] => 'failed',
            $order['qr_expires'] <= $now => 'expired',
            default => 'unpaid',
        };

        return $order + [
            'state' => $state,
            'step' => $step,
            'step_times' => $times,
            'is_auto_status' => $auto,
            'next_in' => $state === 'active' ? $nextIn : null,
            'qr_seconds' => $state === 'unpaid' ? $order['qr_expires'] - $now : 0,
            'total' => round((float) $order['subtotal'] + (float) $order['delivery_fee'], 2),
            'can_cancel' => in_array($state, ['unpaid', 'failed', 'expired'], true) || ($state === 'active' && $step === 0),
            'status_label' => match ($state) {
                'cancelled' => 'ยกเลิกแล้ว',
                'active', 'delivered' => self::STATUSES[$step],
                'checking' => 'กำลังตรวจสอบการชำระเงิน',
                default => 'รอชำระเงิน',
            },
            'payment_label' => match (true) {
                $state === 'cancelled' => $order['paid'] !== null ? 'คืนเงินแล้ว' : 'ไม่มีการเรียกเก็บเงิน',
                $order['payment_method'] === 'cod' => $state === 'delivered' ? 'ชำระเงินแล้ว' : 'ชำระเมื่อได้รับอาหาร',
                $state === 'checking' => 'กำลังตรวจสอบการชำระเงิน',
                $state === 'failed' => 'ชำระเงินไม่สำเร็จ',
                $state === 'expired' => 'QR Code หมดอายุ',
                $state === 'unpaid' => 'รอชำระเงิน',
                default => 'ชำระเงินสำเร็จ',
            },
        ];
    }

    private function unusedReference(): string
    {
        $statement = $this->pdo->prepare('SELECT 1 FROM orders WHERE reference = ?');
        do {
            $reference = 'MK';
            while (strlen($reference) < 10) {
                $reference .= self::REFERENCE_CHARACTERS[random_int(0, strlen(self::REFERENCE_CHARACTERS) - 1)];
            }
            $statement->execute([$reference]);
        } while ($statement->fetchColumn());

        return $reference;
    }
}
