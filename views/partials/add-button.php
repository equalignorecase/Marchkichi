<?php
/** @var array $item @var bool $large */
$large ??= false;
$available = (bool) $item['is_available'];
?>
<form action="/cart/items" method="post" data-add-to-cart class="shrink-0">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="item_id" value="<?= e($item['id']) ?>">
    <input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/') ?>">
    <?php if (!$available): ?>
        <button type="submit" disabled class="btn btn-outline <?= $large ? '' : 'btn-sm' ?>" aria-label="<?= e($item['name_th']) ?> หมดแล้ว">หมด</button>
    <?php else: ?>
        <button type="submit" class="btn btn-outline <?= $large ? '' : 'btn-sm' ?>" aria-label="เพิ่ม<?= e($item['name_th']) ?>ลงตะกร้า">
            <span data-idle class="contents"><?= $large ? 'เพิ่มลงตะกร้า' : icon('plus', 'size-4') . 'เพิ่ม' ?></span>
            <span data-added hidden class="contents [&[hidden]]:hidden"><?= icon('check', 'size-4') ?>เพิ่มแล้ว</span>
        </button>
    <?php endif ?>
</form>
