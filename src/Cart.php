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

    public static function count(): int
    {
        return array_sum($_SESSION['cart'] ?? []);
    }
}
