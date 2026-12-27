<?php
/**
 * @var string $key @var array $item @var int $quantity @var list<array> $toppings
 * @var string $special @var string $note @var float $unit_price @var float $total
 */
$id = (int) $item['id'];
$name = $item['name_th'];
$available = (bool) $item['is_available'];
$unitPrice = $unit_price ?? (float) $item['price'];
$toppings ??= [];
$special ??= $note ?? '';
?>
<li data-key="<?= e($key) ?>" class="flex gap-4 border-b border-border-default py-6 md:gap-6">
    <img src="<?= e(asset('images/dishes/' . $item['image'])) ?>" srcset="<?= e(srcset('dishes/' . $item['image'], 1000, DISH_WIDTHS)) ?>" sizes="(min-width: 768px) 112px, 80px" alt="" width="1000" height="1000" class="size-20 shrink-0 rounded-small bg-bg-subtle object-cover md:size-28 <?= $available ? '' : 'opacity-50' ?>">
    <div class="flex min-w-0 flex-1 flex-col">
        <div class="flex items-start justify-between gap-4">
            <h2 class="min-w-0"><a href="/menu/<?= e($item['slug']) ?>" class="link -my-2 inline-flex min-h-11 items-center"><?= e($name) ?></a></h2>
            <?php if ($available): ?><p class="tabular-nums"><span class="sr-only">รวม </span><?= e(baht($total)) ?></p><?php endif ?>
        </div>
        <?php // One item costs the same as its total, so the unit price is hidden unless quantity > 1 or unavailable. ?>
        <p class="text-text-secondary-strong <?= $available && $quantity === 1 ? 'invisible' : '' ?>"><?= $available ? e(baht($unitPrice)) . ' ต่อรายการ' : 'หมดแล้ว' ?></p>
        <?php if ($toppings): ?>
            <ul class="mt-1.5 flex flex-wrap gap-1.5">
                <?php foreach ($toppings as $topping): ?>
                    <li class="rounded-full bg-bg-subtle px-2.5 py-0.5 text-small text-text-secondary-strong">+ <?= e($topping['name_th']) ?><?php if ($topping['price'] > 0): ?> (<?= e(baht($topping['price'])) ?>)<?php endif ?></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
        <?php if ($special !== ''): ?><p class="mt-1 text-small wrap-anywhere text-text-secondary-strong">ความต้องการพิเศษ: <?= e($special) ?></p><?php endif ?>
        <form action="/cart/update" method="post" data-cart-form class="mt-auto -mb-3 flex items-center justify-between pt-2">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="item_id" value="<?= $id ?>">
            <input type="hidden" name="line_key" value="<?= e($key) ?>">
            <?php if ($available): ?>
                <div role="group" aria-label="จำนวน<?= e($name) ?>" class="-ml-3 flex items-center">
                    <button name="change" value="-1" aria-label="ลดจำนวน<?= e($name) ?>" <?= $quantity <= 1 ? 'aria-disabled="true"' : '' ?> class="btn btn-icon aria-disabled:cursor-not-allowed aria-disabled:bg-transparent aria-disabled:text-text-disabled"><?= icon('minus') ?></button>
                    <span class="min-w-8 text-center tabular-nums"><?= $quantity ?></span>
                    <button name="change" value="1" aria-label="เพิ่มจำนวน<?= e($name) ?>" <?= $quantity >= Cart::MAX_PER_ITEM ? 'aria-disabled="true"' : '' ?> class="btn btn-icon aria-disabled:cursor-not-allowed aria-disabled:bg-transparent aria-disabled:text-text-disabled"><?= icon('plus') ?></button>
                </div>
            <?php endif ?>
            <button name="change" value="remove" aria-label="ลบ<?= e($name) ?>ออกจากตะกร้า" class="link -mr-3 ml-auto h-11 min-w-11 rounded-standard px-3 text-text-secondary-strong hover:text-text-primary">ลบ</button>
        </form>
    </div>
</li>
