<?php /** @var list<array{item: array, quantity: int, total: float}> $lines @var float $subtotal @var float $deliveryFee @var float $total @var list<array> $sides @var bool $hasSoldOut */ ?>
<div data-cart data-count="<?= Cart::count() ?>" data-summary="<?= e($lines ? 'ในตะกร้ามี ' . Cart::count() . ' รายการ ยอดรวม ' . baht($total) : 'ตะกร้าว่าง') ?>">
    <?php if (!$lines): ?>
        <section class="py-24">
            <?php view('partials/ui/state', [
                'level' => 'h1',
                'icon' => 'shopping-bag',
                'heading' => 'ตะกร้าของคุณยังว่างอยู่',
                'body' => 'เลือกเมนูอาหารญี่ปุ่นที่คุณชื่นชอบ แล้วเริ่มสั่งอาหารได้เลย',
                'actionLabel' => 'ดูเมนูอาหาร',
                'actionUrl' => '/menu',
            ]) ?>
        </section>
    <?php else: ?>
        <section class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
            <div class="mx-auto max-w-content">
                <h1 class="text-h2">ตะกร้าสินค้า</h1>
                <div class="mt-4 lg:mt-8 lg:grid lg:grid-cols-[minmax(0,1fr)_22rem] lg:grid-rows-[auto_1fr] lg:items-start lg:gap-x-20">
                    <ul class="lg:border-t lg:border-border-default">
                        <?php foreach ($lines as $line) view('partials/order/cart-line', $line) ?>
                    </ul>

                    <section aria-labelledby="summary-heading" class="mt-10 rounded-card border border-border-default bg-bg-surface p-6 lg:sticky lg:top-28 lg:col-start-2 lg:row-span-2 lg:row-start-1 lg:mt-0">
                        <h2 id="summary-heading" class="text-h3 font-bold">สรุปคำสั่งซื้อ</h2>
                        <?php if ($subtotal > 0): $free = free_delivery($subtotal); $isFree = $free['progress'] >= 1 ?>
                            <div data-key="<?= $isFree ? 'free' : 'progress' ?>" class="mt-4 rounded-standard px-3.5 py-3 text-small <?= $isFree ? 'bg-status-success/10 text-status-success' : 'bg-bg-subtle text-text-primary' ?>">
                                <p class="flex items-center gap-2 <?= $isFree ? 'font-semibold' : '' ?>">
                                    <?= icon($isFree ? 'circle-check' : 'truck', 'size-4' . ($isFree ? '' : ' text-brand-primary')) ?>
                                    <span><?= e($free['message']) ?></span>
                                </p>
                                <?php if (!$isFree): ?>
                                    <div class="mt-2.5 h-1.5 overflow-hidden rounded-full bg-border-default">
                                        <div class="h-full origin-left rounded-full bg-brand-primary transition-transform duration-300" style="transform: scaleX(<?= e($free['progress']) ?>)"></div>
                                    </div>
                                <?php endif ?>
                            </div>
                        <?php endif ?>
                        <div class="mt-5"><?php view('partials/order/order-totals', ['subtotal' => $subtotal, 'deliveryFee' => $deliveryFee, 'total' => $total]) ?></div>
                        <?php if ($hasSoldOut): ?>
                            <p class="mt-6 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span>ลบเมนูที่หมดแล้วออกก่อน จึงจะชำระเงินได้</p>
                        <?php else: ?>
                            <a href="/checkout" class="btn btn-primary mt-6 w-full">ดำเนินการชำระเงิน</a>
                        <?php endif ?>
                        <p class="mt-2 -mb-2 text-center"><a href="/menu" class="link inline-flex min-h-11 items-center">เลือกเมนูเพิ่ม</a></p>
                    </section>

                    <?php if ($sides): ?>
                        <section aria-labelledby="sides-heading" class="mt-12 lg:mt-16">
                            <h2 id="sides-heading" class="text-h3 font-bold">ทานคู่กัน</h2>
                            <ul class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-4 md:gap-x-6">
                                <?php foreach ($sides as $side) view('partials/menu/food-card', ['item' => $side, 'sizes' => '(min-width: 90rem) 194px, (min-width: 64rem) 13vw, (min-width: 48rem) 21vw, 45vw']) ?>
                            </ul>
                        </section>
                    <?php endif ?>
                </div>
            </div>
        </section>
    <?php endif ?>
</div>
<p data-cart-status role="status" class="sr-only"></p>
