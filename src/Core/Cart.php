<?php

declare(strict_types=1);

/**
 * Cart kept in the session as line-keyed entries:
 *   $_SESSION['cart_lines'][lineKey] = ['item_id' => int, 'quantity' => int, 'toppings' => list<string>, 'special' => string]
 * Legacy $_SESSION['cart'] ([item_id => qty]) and $_SESSION['cart_notes'] are migrated automatically on first access.
 */
final class Cart
{
    public const MAX_PER_ITEM = 99;
    public const MAX_NOTE = 200;

    /**
     * Adds a dish (with optional topping IDs and special request note) to the cart.
     * Distinct combinations of item + toppings + special request are kept as separate lines.
     *
     * @param list<string> $toppingIds
     */
    public static function add(int $itemId, int $quantity = 1, array $toppingIds = [], string $special = ''): bool
    {
        self::migrateLegacy();
        $toppingIds = self::normalizeToppings($toppingIds);
        $special = trim($special);
        $key = self::lineKey($itemId, $toppingIds, $special);
        $current = $_SESSION['cart_lines'][$key]['quantity'] ?? 0;
        $total = $current + $quantity;
        if ($total > self::MAX_PER_ITEM) {
            return false;
        }
        $_SESSION['cart_lines'][$key] = [
            'item_id' => $itemId,
            'quantity' => $total,
            'toppings' => $toppingIds,
            'special' => $special,
        ];

        return true;
    }

    /** Changes the quantity of a cart line by $by, staying between 1 and MAX_PER_ITEM. */
    public static function change(string $lineKey, int $by): void
    {
        self::migrateLegacy();
        if (isset($_SESSION['cart_lines'][$lineKey])) {
            $_SESSION['cart_lines'][$lineKey]['quantity'] = max(
                1,
                min(self::MAX_PER_ITEM, $_SESSION['cart_lines'][$lineKey]['quantity'] + $by)
            );
        }
    }

    public static function remove(string $lineKey): void
    {
        self::migrateLegacy();
        unset($_SESSION['cart_lines'][$lineKey]);
    }

    public static function clear(): void
    {
        unset($_SESSION['cart_lines'], $_SESSION['cart'], $_SESSION['cart_notes']);
    }

    /** @return array{item_id: int, quantity: int, toppings: list<string>, special: string}|null */
    public static function findLine(string $lineKey): ?array
    {
        self::migrateLegacy();

        return $_SESSION['cart_lines'][$lineKey] ?? null;
    }

    /** @return list<int> Distinct menu item IDs currently in the cart. */
    public static function itemIds(): array
    {
        self::migrateLegacy();

        return array_values(array_unique(array_map(
            static fn (array $entry): int => (int) $entry['item_id'],
            $_SESSION['cart_lines'] ?? []
        )));
    }

    /**
     * The cart as displayable lines. Items deleted from the menu are automatically pruned.
     *
     * @param array<int, array<string, mixed>> $items Menu items indexed by id.
     * @return list<array{
     *   key: string,
     *   item: array<string, mixed>,
     *   quantity: int,
     *   toppings: list<array{id: string, name_th: string, price: float, categories: list<string>, is_available: bool}>,
     *   special: string,
     *   note: string,
     *   unit_price: float,
     *   total: float
     * }>
     */
    public static function lines(array $items, ?ToppingRepository $toppingRepo = null): array
    {
        self::migrateLegacy();
        $toppingRepo ??= new ToppingRepository();
        $lines = [];

        foreach ($_SESSION['cart_lines'] ?? [] as $key => $entry) {
            $id = (int) $entry['item_id'];
            if (!isset($items[$id])) {
                self::remove($key);
                continue;
            }
            $toppings = $toppingRepo->resolve($entry['toppings'] ?? []);
            $toppingTotal = array_sum(array_column($toppings, 'price'));
            $unitPrice = round((float) $items[$id]['price'] + $toppingTotal, 2);
            $quantity = (int) $entry['quantity'];
            $special = (string) ($entry['special'] ?? '');

            $lines[] = [
                'key' => $key,
                'item' => $items[$id],
                'quantity' => $quantity,
                'toppings' => $toppings,
                'special' => $special,
                'note' => ToppingRepository::formatNote($toppings, $special),
                'unit_price' => $unitPrice,
                'total' => round($unitPrice * $quantity, 2),
            ];
        }

        return $lines;
    }

    /** @param list<array{item: array<string, mixed>}> $lines */
    public static function hasSoldOut(array $lines): bool
    {
        foreach ($lines as $line) {
            if (!$line['item']['is_available']) {
                return true;
            }
        }

        return false;
    }

    /** @param array<int, array<string, mixed>> $items Menu items indexed by id. Sold out items are not counted. */
    public static function subtotal(array $items, ?ToppingRepository $toppingRepo = null): float
    {
        $subtotal = 0.0;
        foreach (self::lines($items, $toppingRepo) as $line) {
            if ($line['item']['is_available']) {
                $subtotal += $line['total'];
            }
        }

        return round($subtotal, 2);
    }

    public static function count(): int
    {
        self::migrateLegacy();

        return array_sum(array_column($_SESSION['cart_lines'] ?? [], 'quantity'));
    }

    /** @param list<string> $toppingIds */
    public static function lineKey(int $itemId, array $toppingIds, string $special): string
    {
        $toppingIds = self::normalizeToppings($toppingIds);
        $special = trim($special);
        if ($toppingIds === [] && $special === '') {
            return (string) $itemId;
        }

        return $itemId . '_' . substr(hash('sha256', implode(',', $toppingIds) . '|' . $special), 0, 12);
    }

    /** @param list<string> $toppingIds @return list<string> */
    private static function normalizeToppings(array $toppingIds): array
    {
        $clean = array_values(array_unique(array_filter(array_map('strval', $toppingIds), static fn (string $v): bool => $v !== '')));
        sort($clean);

        return $clean;
    }

    private static function migrateLegacy(): void
    {
        if (isset($_SESSION['cart_lines']) || empty($_SESSION['cart'])) {
            return;
        }
        $_SESSION['cart_lines'] = [];
        foreach ($_SESSION['cart'] as $itemId => $quantity) {
            $id = (int) $itemId;
            $qty = max(1, min(self::MAX_PER_ITEM, (int) $quantity));
            $note = trim((string) ($_SESSION['cart_notes'][$id] ?? ''));
            $key = self::lineKey($id, [], $note);
            $_SESSION['cart_lines'][$key] = [
                'item_id' => $id,
                'quantity' => $qty,
                'toppings' => [],
                'special' => $note,
            ];
        }
        unset($_SESSION['cart'], $_SESSION['cart_notes']);
    }
}
