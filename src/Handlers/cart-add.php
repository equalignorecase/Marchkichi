<?php

declare(strict_types=1);

/** POST /cart/items. Returns JSON to the page script, or redirects when JavaScript is off. */

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

$respond = static function (int $status, string $message) use ($wantsJson, &$menu): void {
    $returnTo = local_path($_POST['return_to'] ?? null, '/menu');
    $action = $status === 200 && $returnTo !== '/cart' ? ['label' => 'ดูตะกร้า', 'url' => '/cart'] : null;
    if ($wantsJson) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        $data = ['message' => $message, 'count' => Cart::count()];
        if ($status === 200) {
            $data['freeDelivery'] = free_delivery(Cart::subtotal($menu->findMany(Cart::itemIds())));
            if ($action !== null) {
                $data['action'] = $action;
            }
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);

        return;
    }
    flash($status < 400 ? 'ok' : 'error', $message, $action);
    header("Location: $returnTo", true, 303);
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

// Only the dish page sends quantity, toppings, special presets, and note.
$quantity = filter_var($_POST['quantity'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => Cart::MAX_PER_ITEM]]);

if ($item === null) {
    $respond(404, 'ไม่พบเมนูนี้');
} elseif (!$item['is_available']) {
    $respond(409, $item['name_th'] . ' หมดแล้ว');
} else {
    $toppingRepo = new ToppingRepository();
    $categorySlug = (string) ($item['category_slug'] ?? '');
    $rawToppings = is_array($_POST['toppings'] ?? null) ? array_values(array_filter($_POST['toppings'], 'is_string')) : [];
    $selectedToppings = $toppingRepo->resolve($rawToppings, $categorySlug, true);
    $toppingIds = array_column($selectedToppings, 'id');

    $allowedPresets = $toppingRepo->specialRequestsForCategory($categorySlug);
    $rawPresets = is_array($_POST['special_presets'] ?? null) ? array_values(array_filter($_POST['special_presets'], 'is_string')) : [];
    $chosenPresets = array_values(array_unique(array_filter(
        $rawPresets,
        static fn (string $label): bool => in_array($label, $allowedPresets, true)
    )));
    $customNote = post_text('note', 120);
    $specialParts = $chosenPresets;
    if ($customNote !== '') {
        $specialParts[] = $customNote;
    }
    $special = mb_substr(implode(', ', $specialParts), 0, 150);

    if ($quantity === false || !Cart::add((int) $item['id'], $quantity, $toppingIds, $special)) {
        $respond(422, 'สั่งเมนูนี้ได้ 1–' . Cart::MAX_PER_ITEM . ' รายการต่อออเดอร์');
    } else {
        $toppingNote = $selectedToppings !== [] ? ' (+' . count($selectedToppings) . ' ท็อปปิ้ง)' : '';
        $respond(200, 'เพิ่ม' . $item['name_th'] . $toppingNote . ($quantity > 1 ? " $quantity รายการ" : '') . 'ลงตะกร้าแล้ว');
    }
}
