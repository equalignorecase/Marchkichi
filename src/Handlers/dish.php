<?php

declare(strict_types=1);

/** GET /menu/{slug}. */

/** @var string $slug */
$menu = new MenuRepository(Database::connection());
$item = $menu->findBySlug($slug);

if ($item === null) {
    render('message', [
        'title' => 'ไม่พบเมนูนี้ | Marchkichi',
        'active' => 'menu',
        'heading' => 'ไม่พบเมนูนี้',
        'body' => 'เมนูอาจถูกนำออกแล้ว ลองเลือกเมนูอื่นจากหน้าเมนูอาหาร',
    ], 404);

    return;
}

$toppingRepo = new ToppingRepository();

render('dish', [
    'title' => $item['name_th'] . ' | Marchkichi',
    'active' => 'menu',
    'item' => $item,
    'toppings' => $toppingRepo->availableForCategory((string) $item['category_slug']),
    'specialPresets' => $toppingRepo->specialRequestsForCategory((string) $item['category_slug']),
    'related' => $menu->related($item),
]);
