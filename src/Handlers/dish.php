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

render('dish', [
    'title' => $item['name_th'] . ' | Marchkichi',
    'active' => 'menu',
    'item' => $item,
    'note' => Cart::note((int) $item['id']),
    'related' => $menu->related($item),
]);
