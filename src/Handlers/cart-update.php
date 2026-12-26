<?php

declare(strict_types=1);

/** POST /cart/update. Always redirects to the cart. The page script follows and shows the new cart in place. */

$itemId = (int) filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
$change = $_POST['change'] ?? null;

if (!csrf_valid()) {
    $_SESSION['flash'] = ['ok' => false, 'message' => 'หน้านี้หมดอายุแล้ว กรุณาลองอีกครั้ง'];
} elseif ($change === 'remove') {
    $item = (new MenuRepository(Database::connection()))->find($itemId);
    Cart::remove($itemId);
    $_SESSION['flash'] = ['ok' => true, 'message' => 'นำ' . ($item['name_th'] ?? 'รายการ') . 'ออกจากตะกร้าแล้ว'];
} elseif ($change === '1' || $change === '-1') {
    Cart::change($itemId, (int) $change);
}

header('Location: /cart', true, 303);
