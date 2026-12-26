<?php /** @var array $item */ ?>
<form action="/cart/items" method="post" data-add-to-cart class="relative shrink-0">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="item_id" value="<?= e($item['id']) ?>">
    <input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/') ?>">
    <button type="submit" class="btn btn-add" aria-label="เพิ่ม<?= e($item['name_th']) ?>ลงตะกร้า">
        <span data-idle class="contents"><?= icon('plus') ?></span>
        <span data-added hidden class="contents [&[hidden]]:hidden"><?= icon('check') ?></span>
    </button>
</form>
