<?php

declare(strict_types=1);

/** POST /cart/update. Always redirects to the cart. The page script follows and shows the new cart in place. */

$lineKey = is_string($_POST['line_key'] ?? null) && $_POST['line_key'] !== ''
    ? $_POST['line_key']
    : (string) ((int) filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT));
$change = $_POST['change'] ?? null;

if (!csrf_valid()) {
    flash('error', 'หน้านี้หมดอายุแล้ว กรุณาลองอีกครั้ง');
} elseif ($change === 'remove') {
    $line = Cart::findLine($lineKey);
    $item = $line !== null ? (new MenuRepository(Database::connection()))->find($line['item_id']) : null;
    Cart::remove($lineKey);
    flash('ok', 'นำ' . ($item['name_th'] ?? 'รายการ') . 'ออกจากตะกร้าแล้ว');
} elseif ($change === '1' || $change === '-1') {
    Cart::change($lineKey, (int) $change);
}

header('Location: /cart', true, 303);
