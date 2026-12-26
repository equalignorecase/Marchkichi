<?php

declare(strict_types=1);

/** Cart kept in the session as [menu item id => quantity]. */
final class Cart
{
    public const MAX_PER_ITEM = 99;

    /** Returns false when the item is already at the maximum quantity. */
    public static function add(int $itemId): bool
    {
        $quantity = $_SESSION['cart'][$itemId] ?? 0;
        if ($quantity >= self::MAX_PER_ITEM) {
            return false;
        }
        $_SESSION['cart'][$itemId] = $quantity + 1;

        return true;
    }

    /** Changes the quantity of an item in the cart by a few, staying between 1 and the maximum. */
    public static function change(int $itemId, int $by): void
    {
        if (isset($_SESSION['cart'][$itemId])) {
            $_SESSION['cart'][$itemId] = max(1, min(self::MAX_PER_ITEM, $_SESSION['cart'][$itemId] + $by));
        }
    }

    public static function remove(int $itemId): void
    {
        unset($_SESSION['cart'][$itemId]);
    }

    /** @return array<int, int> Quantity by menu item id, in the order the items were added. */
    public static function quantities(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    /** @param array<int, array<string, mixed>> $items Menu items by id. Sold out items are not counted. */
    public static function subtotal(array $items): float
    {
        $subtotal = 0.0;
        foreach (self::quantities() as $id => $quantity) {
            if ($items[$id]['is_available'] ?? false) {
                $subtotal += (float) $items[$id]['price'] * $quantity;
            }
        }

        return round($subtotal, 2);
    }

    public static function count(): int
    {
        return array_sum($_SESSION['cart'] ?? []);
    }
}
