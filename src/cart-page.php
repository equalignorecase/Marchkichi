<?php

declare(strict_types=1);

$quantities = Cart::quantities();
$menu = new MenuRepository(Database::connection());
$items = $menu->findMany(array_keys($quantities));

$lines = [];
$subtotal = 0.0;
$hasSoldOut = false;
foreach ($quantities as $id => $quantity) {
    if (!isset($items[$id])) {
        // The restaurant deleted this menu item.
        Cart::remove($id);
        continue;
    }
    $lineTotal = round((float) $items[$id]['price'] * $quantity, 2);
    $lines[] = ['item' => $items[$id], 'quantity' => $quantity, 'total' => $lineTotal];
    if ($items[$id]['is_available']) {
        $subtotal = round($subtotal + $lineTotal, 2);
    } else {
        $hasSoldOut = true;
    }
}

$deliveryFee = $subtotal > 0 ? (float) restaurant()['delivery_fee'] : 0.0;

render('cart', [
    'title' => 'ตะกร้าสินค้า | Marchkichi',
    'lines' => $lines,
    'subtotal' => $subtotal,
    'deliveryFee' => $deliveryFee,
    'total' => $subtotal + $deliveryFee,
    'sides' => $lines ? $menu->sides(array_keys(Cart::quantities())) : [],
    'hasSoldOut' => $hasSoldOut,
]);
