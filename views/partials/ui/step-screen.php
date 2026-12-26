<?php
/**
 * A small picture of the real page for one step of "how to order" on Home. Built from the same words, prices and
 * dishes as the site, so it stays right when they change. Decoration only: hidden from screen readers, not clickable.
 */
/** @var string $screen menu, pay or track. @var array $dishes The first one is the dish being ordered. */
$price = (float) $dishes[0]['price'];
$fee = delivery_fee($price);
$current = 3; // กำลังจัดส่ง
?>
<div aria-hidden="true" class="step-screen">
    <div class="step-screen-page">
        <?php if ($screen === 'menu'): ?>
            <p class="flex items-center justify-between font-bold">เมนูอาหาร<span class="relative"><?= icon('shopping-bag') ?><span class="absolute -top-1.5 -right-2 flex size-4 items-center justify-center rounded-full bg-brand-primary font-latin text-[0.625rem] leading-none text-text-on-brand">1</span></span></p>
            <?php foreach ($dishes as $index => $dish): ?>
                <div class="mt-3 flex items-center gap-3">
                    <img src="<?= e(asset('images/dishes/' . $dish['image'])) ?>" srcset="<?= e(srcset('dishes/' . $dish['image'], 1000, DISH_WIDTHS)) ?>" sizes="64px" alt="" width="1000" height="1000" loading="lazy" class="size-16 shrink-0 rounded-small bg-bg-subtle object-cover">
                    <p class="min-w-0 flex-1"><span class="block truncate"><?= e($dish['name_th']) ?></span><span class="block font-bold"><?= e(baht($dish['price'])) ?></span></p>
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-standard text-text-on-brand <?= $index === 0 ? 'bg-status-success' : 'bg-brand-primary' ?>"><?= icon($index === 0 ? 'check' : 'plus', 'size-4') ?></span>
                </div>
            <?php endforeach ?>
        <?php elseif ($screen === 'pay'): ?>
            <p class="font-bold">วิธีชำระเงิน</p>
            <p class="mt-3 flex items-center gap-2 rounded-standard border border-brand-primary bg-brand-primary-soft px-3 py-2"><span class="size-4 shrink-0 rounded-full border-5 border-brand-primary bg-bg-surface"></span><span class="flex-1">พร้อมเพย์</span><?= icon('qr-code', 'size-4') ?></p>
            <p class="mt-2 flex items-center gap-2 rounded-standard border border-border-control px-3 py-2"><span class="size-4 shrink-0 rounded-full border border-border-control"></span><span class="flex-1">เงินสดปลายทาง</span><?= icon('banknote', 'size-4') ?></p>
            <p class="mt-3 flex justify-between text-text-secondary-strong">ค่าจัดส่ง<span><?= $fee > 0 ? e(baht($fee)) : 'ฟรี' ?></span></p>
            <p class="flex justify-between font-bold">ยอดรวมทั้งหมด<span><?= e(baht($price + $fee)) ?></span></p>
            <p class="mt-3 rounded-standard bg-brand-primary py-2 text-center font-bold text-text-on-brand">ยืนยันคำสั่งซื้อ</p>
        <?php else: ?>
            <p class="flex items-center gap-2 font-bold text-brand-primary"><?= icon('truck') ?><?= e(OrderRepository::STATUSES[$current]) ?></p>
            <ul class="mt-3">
                <?php foreach (OrderRepository::STATUSES as $index => $label): ?>
                    <li class="step-screen-status <?= $index <= $current ? 'is-reached' : '' ?> <?= $index === $current ? 'font-bold' : '' ?>"><span><?= $index < $current ? icon('check', 'size-3') : '' ?></span><?= e($label) ?></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
</div>
