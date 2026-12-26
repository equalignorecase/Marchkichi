<?php

declare(strict_types=1);

/**
 * One order: /orders/{reference} (tracking), .../payment and .../confirmation,
 * and the forms on them: POST .../pay, .../fail, .../retry and .../cancel.
 */

/** @var string $reference @var string $action */
$user = customer_or_login($method === 'POST' ? "/orders/$reference" : $path);
if ($user === null) {
    return;
}

$orders = new OrderRepository(Database::connection());
$order = $orders->find($user['id'], $reference);
$pages = ['', 'payment', 'confirmation'];

if ($order === null || in_array($action, $pages, true) === ($method === 'POST')) {
    render('message', [
        'title' => 'ไม่พบออเดอร์นี้ | Marchkichi',
        'heading' => 'ไม่พบออเดอร์นี้',
        'body' => 'ตรวจสอบหมายเลขออเดอร์อีกครั้ง หรือเลือกดูจากประวัติการสั่งอาหาร',
        'actionLabel' => 'ดูประวัติการสั่งอาหาร',
        'actionUrl' => '/orders',
    ], 404);

    return;
}

$orderUrl = "/orders/$reference";
$awaitsPayment = in_array($order['state'], ['unpaid', 'failed', 'expired', 'checking'], true);

if ($method === 'POST') {
    $next = $action === 'cancel' ? $orderUrl : "$orderUrl/payment";
    if (!csrf_valid()) {
        flash('error', 'หน้านี้หมดอายุแล้ว กรุณาลองอีกครั้ง');
    } elseif ($action === 'pay') {
        $orders->pay((int) $order['id']);
        flash('info', 'กำลังตรวจสอบการชำระเงิน...');
    } elseif ($action === 'fail') {
        $orders->failPayment((int) $order['id']);
        flash('error', 'การชำระเงินไม่สำเร็จ ลองขอ QR Code ใหม่');
    } elseif ($action === 'retry') {
        $orders->retryPayment((int) $order['id']);
        flash('info', 'สร้าง QR Code ใหม่แล้ว');
    } elseif ($orders->cancel((int) $order['id'])) {
        flash('ok', 'ยกเลิกออเดอร์แล้ว');
    } elseif ($order['state'] !== 'cancelled') {
        flash('error', 'ยกเลิกไม่ได้แล้ว ร้านเริ่มเตรียมอาหารแล้ว');
    }
    header("Location: $next", true, 303);

    return;
}

if ($action === 'payment' && !$awaitsPayment) {
    header('Location: ' . ($order['state'] === 'cancelled' ? $orderUrl : "$orderUrl/confirmation"), true, 303);
} elseif ($action === 'confirmation' && $awaitsPayment) {
    header("Location: $orderUrl/payment", true, 303);
} elseif ($action === 'confirmation' && $order['state'] === 'cancelled') {
    header("Location: $orderUrl", true, 303);
} else {
    [$page, $title] = [
        '' => ['orders/track', 'ติดตามออเดอร์'],
        'payment' => ['orders/payment', 'ชำระเงินผ่านพร้อมเพย์'],
        'confirmation' => ['orders/confirmation', 'ได้รับคำสั่งซื้อแล้ว'],
    ][$action];
    render($page, ['title' => "$title | Marchkichi", 'active' => $action === '' ? 'track' : '', 'order' => $order]);
}
