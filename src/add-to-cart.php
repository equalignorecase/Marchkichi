<?php

declare(strict_types=1);

/** POST /cart/items. Returns JSON to the page script, or redirects when JavaScript is off. */

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

$respond = static function (int $status, string $message) use ($wantsJson, &$menu): void {
    if ($wantsJson) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        $data = ['message' => $message, 'count' => Cart::count()];
        if ($status === 200) {
            $data['freeDelivery'] = free_delivery(Cart::subtotal($menu->findMany(array_keys(Cart::quantities()))));
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);

        return;
    }
    $_SESSION['flash'] = ['ok' => $status < 400, 'message' => $message];
    header('Location: ' . local_path($_POST['return_to'] ?? null, '/menu'), true, 303);
};

if ($method !== 'POST') {
    header('Allow: POST');
    $respond(405, 'ไม่รองรับคำขอนี้');

    return;
}

if (!csrf_valid()) {
    $respond(403, 'หน้านี้หมดอายุแล้ว กรุณารีเฟรชแล้วลองอีกครั้ง');

    return;
}

$menu = new MenuRepository(Database::connection());
$item = $menu->find((int) filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT));

if ($item === null) {
    $respond(404, 'ไม่พบเมนูนี้');
} elseif (!$item['is_available']) {
    $respond(409, $item['name_th'] . ' หมดแล้ว');
} elseif (!Cart::add((int) $item['id'])) {
    $respond(422, 'เพิ่มเมนูนี้ได้สูงสุด ' . Cart::MAX_PER_ITEM . ' รายการ');
} else {
    $respond(200, 'เพิ่ม' . $item['name_th'] . 'ลงตะกร้าแล้ว');
}
