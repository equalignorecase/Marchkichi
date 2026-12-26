<?php

declare(strict_types=1);

$menu = new MenuRepository(Database::connection());
$items = $menu->findMany(array_keys(Cart::quantities()));
$lines = Cart::lines($items);
$subtotal = Cart::subtotal($items);
$deliveryFee = delivery_fee($subtotal);

render('cart', [
    'title' => 'ตะกร้าสินค้า | Marchkichi',
    'lines' => $lines,
    'subtotal' => $subtotal,
    'deliveryFee' => $deliveryFee,
    'total' => $subtotal + $deliveryFee,
    'sides' => $lines ? $menu->sides(array_keys(Cart::quantities())) : [],
    'hasSoldOut' => Cart::hasSoldOut($lines),
]);
