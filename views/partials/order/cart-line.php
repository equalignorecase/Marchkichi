<?php
/** @var array $item @var int $quantity @var string $note @var float $total */
$id = (int) $item['id'];
$name = $item['name_th'];
$available = (bool) $item['is_available'];
?>
<li data-key="<?= $id ?>" class="flex gap-4 border-b border-border-default py-6 md:gap-6">
    <img src="<?= e(asset('images/dishes/' . $item['image'])) ?>" srcset="<?= e(srcset('dishes/' . $item['image'], 1000, DISH_WIDTHS)) ?>" sizes="(min-width: 768px) 112px, 80px" alt="" width="1000" height="1000" class="size-20 shrink-0 rounded-small bg-bg-subtle object-cover md:size-28 <?= $available ? '' : 'opacity-50' ?>">
    <div class="flex min-w-0 flex-1 flex-col">
        <div class="flex items-start justify-between gap-4">
            <h2 class="min-w-0"><a href="/menu/<?= e($item['slug']) ?>" class="link -my-2 inline-flex min-h-11 items-center"><?= e($name) ?></a></h2>
            <?php if ($available): ?><p><span class="sr-only">รวม </span><?= e(baht($total)) ?></p><?php endif ?>
        </div>
        <?php // One item costs the same as its total, so the unit price is hidden but keeps its place. ?>
        <p class="text-text-secondary-strong <?= $available && $quantity === 1 ? 'invisible' : '' ?>"><?= $available ? e(baht($item['price'])) . ' ต่อรายการ' : 'หมดแล้ว' ?></p>
        <?php if ($note !== ''): ?><p class="text-small wrap-anywhere text-text-secondary-strong">หมายเหตุ: <?= e($note) ?></p><?php endif ?>
        <form action="/cart/update" method="post" data-cart-form class="mt-auto -mb-3 flex items-center justify-between pt-1">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="item_id" value="<?= $id ?>">
            <?php if ($available): ?>
                <div role="group" aria-label="จำนวน<?= e($name) ?>" class="-ml-3 flex items-center">
                    <button name="change" value="-1" aria-label="ลดจำนวน<?= e($name) ?>" <?= $quantity <= 1 ? 'aria-disabled="true"' : '' ?> class="btn btn-icon aria-disabled:cursor-not-allowed aria-disabled:bg-transparent aria-disabled:text-text-disabled"><?= icon('minus') ?></button>
                    <span class="min-w-8 text-center"><?= $quantity ?></span>
                    <button name="change" value="1" aria-label="เพิ่มจำนวน<?= e($name) ?>" <?= $quantity >= Cart::MAX_PER_ITEM ? 'aria-disabled="true"' : '' ?> class="btn btn-icon aria-disabled:cursor-not-allowed aria-disabled:bg-transparent aria-disabled:text-text-disabled"><?= icon('plus') ?></button>
                </div>
            <?php endif ?>
            <button name="change" value="remove" aria-label="ลบ<?= e($name) ?>ออกจากตะกร้า" class="link -mr-3 ml-auto h-11 min-w-11 rounded-standard px-3 text-text-secondary-strong hover:text-text-primary">ลบ</button>
        </form>
    </div>
</li>
