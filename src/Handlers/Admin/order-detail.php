<?php

declare(strict_types=1);

/** GET and POST /admin/orders/{reference} — view order and update its status. */

/** @var string $reference */
$pdo = Database::connection();
$admin = admin_or_redirect($pdo, "/admin/orders/$reference");
if ($admin === null) {
    return;
}

$repo = new OrderRepository($pdo);
$order = $repo->findAny($reference);
if ($order === null) {
    render_admin('order-detail', [
        'title' => 'ไม่พบออเดอร์ | หลังบ้าน Marchkichi',
        'active' => 'orders',
        'admin' => $admin,
        'order' => null,
    ], 404);

    return;
}

if ($method === 'POST') {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    if (!csrf_valid()) {
        $_SESSION['flash'] = ['ok' => false, 'message' => 'หน้านี้หมดอายุแล้ว กรุณาลองอีกครั้ง'];
    } elseif ($action === 'step') {
        $step = filter_input(INPUT_POST, 'step', FILTER_VALIDATE_INT);
        if ($step !== false && $step !== null && $repo->updateStatusStep((int) $order['id'], $step)) {
            $_SESSION['flash'] = ['ok' => true, 'message' => 'อัปเดตสถานะเป็น “' . OrderRepository::STATUSES[$step] . '” แล้ว'];
        } else {
            $_SESSION['flash'] = ['ok' => false, 'message' => 'ไม่สามารถอัปเดตสถานะออเดอร์นี้ได้'];
        }
    } elseif ($action === 'mark_paid') {
        if ($repo->markPaidByAdmin((int) $order['id'])) {
            $_SESSION['flash'] = ['ok' => true, 'message' => 'ยืนยันการชำระเงินและรับออเดอร์แล้ว'];
        } else {
            $_SESSION['flash'] = ['ok' => false, 'message' => 'ออเดอร์นี้ไม่ได้อยู่ในสถานะรอชำระเงิน'];
        }
    } elseif ($action === 'cancel') {
        if ($repo->cancelByAdmin((int) $order['id'])) {
            $_SESSION['flash'] = ['ok' => true, 'message' => 'ยกเลิกออเดอร์ ' . $order['reference'] . ' แล้ว'];
        } else {
            $_SESSION['flash'] = ['ok' => false, 'message' => 'ไม่สามารถยกเลิกออเดอร์ที่จัดส่งสำเร็จหรือยกเลิกไปแล้ว'];
        }
    }
    header("Location: /admin/orders/$reference", true, 303);

    return;
}

render_admin('order-detail', [
    'title' => 'ออเดอร์ ' . $order['reference'] . ' | หลังบ้าน Marchkichi',
    'active' => 'orders',
    'admin' => $admin,
    'order' => $order,
]);
