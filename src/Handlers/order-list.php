<?php

declare(strict_types=1);

/** GET /orders, and GET /track, which opens the newest order still on its way. */

$user = customer_or_login($path);
if ($user === null) {
    return;
}

$latest = (new OrderRepository(Database::connection()))->latest($user['id']);

if ($path === '/orders') {
    render('account/orders', ['title' => 'ประวัติการสั่งอาหาร | Marchkichi', 'orders' => $latest]);

    return;
}

foreach ($latest as $order) {
    if (!in_array($order['state'], ['delivered', 'cancelled'], true)) {
        header('Location: /orders/' . $order['reference'], true, 303);

        return;
    }
}

render('message', [
    'title' => 'ติดตามออเดอร์ | Marchkichi',
    'active' => 'track',
    'icon' => 'truck',
    'heading' => 'ไม่มีออเดอร์ที่กำลังดำเนินการ',
    'body' => $latest ? 'ออเดอร์ที่ผ่านมาอยู่ในประวัติการสั่งอาหาร' : 'เมื่อสั่งอาหารแล้ว ดูสถานะออเดอร์ได้ที่หน้านี้',
    'actionLabel' => $latest ? 'ดูประวัติการสั่งอาหาร' : 'ดูเมนูอาหาร',
    'actionUrl' => $latest ? '/orders' : '/menu',
]);
