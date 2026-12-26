<?php
/** @var array $item @var bool $large Text button instead of the + icon. */
$large ??= false;
?>
<form action="/cart/items" method="post" data-add-to-cart class="shrink-0">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="item_id" value="<?= e($item['id']) ?>">
    <input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/') ?>">
    <button type="submit" class="btn <?= $large ? 'btn-outline' : 'btn-icon btn-add -mr-3' ?>" aria-label="เพิ่ม<?= e($item['name_th']) ?>ลงตะกร้า">
        <span data-idle class="contents"><?= $large ? 'เพิ่มลงตะกร้า' : icon('plus') ?></span>
        <span data-added hidden class="contents [&[hidden]]:hidden"><?= icon('check') ?><?= $large ? 'เพิ่มแล้ว' : '' ?></span>
    </button>
</form>
