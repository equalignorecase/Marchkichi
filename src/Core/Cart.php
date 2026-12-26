<?php

declare(strict_types=1);

/** Cart kept in the session as [menu item id => quantity], with notes to the kitchen as [menu item id => note]. */
final class Cart
{
    public const MAX_PER_ITEM = 99;
    public const MAX_NOTE = 200;

    /** Returns false, and adds nothing, when the item would go over the maximum quantity. */
    public static function add(int $itemId, int $quantity = 1): bool
    {
        $total = ($_SESSION['cart'][$itemId] ?? 0) + $quantity;
        if ($total > self::MAX_PER_ITEM) {
            return false;
        }
        $_SESSION['cart'][$itemId] = $total;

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
        unset($_SESSION['cart'][$itemId], $_SESSION['cart_notes'][$itemId]);
    }

    public static function clear(): void
    {
        unset($_SESSION['cart'], $_SESSION['cart_notes']);
    }

    public static function note(int $itemId): string
    {
        return $_SESSION['cart_notes'][$itemId] ?? '';
    }

    public static function setNote(int $itemId, string $note): void
    {
        $_SESSION['cart_notes'][$itemId] = $note;
    }

    /**
     * The cart as lines to show. Items the restaurant has deleted from the menu are taken out of the cart.
     *
     * @param array<int, array<string, mixed>> $items Menu items by id.
     * @return list<array{item: array<string, mixed>, quantity: int, note: string, total: float}>
     */
    public static function lines(array $items): array
    {
        $lines = [];
        foreach (self::quantities() as $id => $quantity) {
            if (!isset($items[$id])) {
                self::remove($id);
                continue;
            }
            $lines[] = [
                'item' => $items[$id],
                'quantity' => $quantity,
                'note' => self::note($id),
                'total' => round((float) $items[$id]['price'] * $quantity, 2),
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
