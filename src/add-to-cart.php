<?php

declare(strict_types=1);

/** POST /cart/items. Returns JSON to the page script, or redirects when JavaScript is off. */

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

$respond = static function (int $status, string $message) use ($wantsJson): void {
    if ($wantsJson) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['message' => $message, 'count' => Cart::count()], JSON_UNESCAPED_UNICODE);

        return;
    }
    $_SESSION['flash'] = ['ok' => $status < 400, 'message' => $message];
    // Only local paths are allowed, so the form cannot redirect to another site.
    $returnTo = is_string($_POST['return_to'] ?? null) ? $_POST['return_to'] : '/menu';
    if (!preg_match('~^/(?![/\\\\])[^\r\n]*$~', $returnTo)) {
        $returnTo = '/menu';
    }
    header("Location: $returnTo", true, 303);
};

if ($method !== 'POST') {
    header('Allow: POST');
    $respond(405, 'ไม่รองรับคำขอนี้');

    return;
}

$token = $_POST['csrf'] ?? '';
if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
    $respond(403, 'หน้านี้หมดอายุแล้ว กรุณารีเฟรชแล้วลองอีกครั้ง');

    return;
}

$item = (new MenuRepository(Database::connection()))->find((int) filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT));

if ($item === null) {
    $respond(404, 'ไม่พบเมนูนี้');
} elseif (!$item['is_available']) {
    $respond(409, $item['name_th'] . ' หมดแล้ว');
} elseif (!Cart::add((int) $item['id'])) {
    $respond(422, 'เพิ่มเมนูนี้ได้สูงสุด ' . Cart::MAX_PER_ITEM . ' รายการ');
} else {
    $respond(200, 'เพิ่ม' . $item['name_th'] . 'ลงตะกร้าแล้ว');
}
