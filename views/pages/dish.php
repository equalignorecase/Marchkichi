<?php
/** @var array $item @var string $note Note already in the cart. @var list<array> $related */
$available = (bool) $item['is_available'];
?>
<section class="px-6 pt-6 pb-20 lg:px-20 lg:pt-10 lg:pb-24">
    <div class="mx-auto max-w-content">
        <nav aria-label="ตำแหน่งในเว็บไซต์">
            <ol class="flex flex-wrap items-center gap-x-2 text-text-secondary-strong">
                <li><a href="/menu" class="link inline-flex min-h-11 items-center">เมนูอาหาร</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="<?= e(menu_url(['category' => $item['category_slug']])) ?>" class="link inline-flex min-h-11 items-center"><?= e($item['category_name']) ?></a></li>
            </ol>
        </nav>

        <div class="mt-2 grid gap-8 md:grid-cols-2 md:gap-10 lg:mt-4 lg:gap-20">
            <div class="aspect-square overflow-hidden rounded-card bg-bg-subtle md:self-start">
                <img src="<?= e(asset('images/dishes/' . $item['image'])) ?>" srcset="<?= e(srcset('dishes/' . $item['image'], 1000, DISH_WIDTHS)) ?>" sizes="(min-width: 90rem) 600px, (min-width: 48rem) 45vw, 90vw" alt="<?= e($item['name_th']) ?>" width="1000" height="1000" fetchpriority="high" class="size-full object-cover <?= $available ? '' : 'opacity-50' ?>">
            </div>

            <div class="md:self-center">
                <h1 class="text-h2 lg:text-h1"><?= e($item['name_th']) ?></h1>
                <?php if ($item['name_en'] !== ''): ?><p lang="en" class="font-latin text-text-secondary-strong"><?= e($item['name_en']) ?></p><?php endif ?>
                <p class="mt-4 max-w-[60ch] text-lead"><?= e($item['description_th']) ?></p>
                <p class="mt-6 text-h2 font-bold"><?= e(baht($item['price'])) ?></p>

                <?php if (!$available): ?>
                    <p class="mt-2 flex items-center gap-2 text-status-error"><?= icon('circle-alert') ?>หมดแล้ว สั่งไม่ได้ในขณะนี้</p>
                    <a href="/menu" class="btn btn-outline mt-8">เลือกเมนูอื่น</a>
                <?php else: ?>
                    <p class="mt-2 flex items-center gap-2 text-status-success"><?= icon('circle-check') ?>พร้อมสั่ง</p>
                    <form action="/cart/items" method="post" data-add-to-cart data-dish-form data-price="<?= e($item['price']) ?>" class="mt-8">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="item_id" value="<?= e($item['id']) ?>">
                        <input type="hidden" name="return_to" value="/menu/<?= e($item['slug']) ?>">

                        <label for="note" class="block">หมายเหตุถึงร้าน (ถ้ามี)</label>
                        <input id="note" name="note" type="text" maxlength="<?= Cart::MAX_NOTE ?>" value="<?= e($note) ?>" placeholder="เช่น ไม่ใส่ต้นหอม" autocomplete="off" class="field w-full rounded-none">

                        <div class="mt-8 flex flex-wrap items-end gap-4">
                            <div>
                                <label for="quantity" class="block">จำนวน</label>
                                <div class="mt-2 flex h-12 w-fit items-center rounded-standard border border-border-control">
                                    <button type="button" hidden data-quantity-step="-1" aria-label="ลดจำนวน" class="quantity-step"><?= icon('minus') ?></button>
                                    <input id="quantity" name="quantity" type="number" inputmode="numeric" min="1" max="<?= Cart::MAX_PER_ITEM ?>" value="1" required class="h-full w-14 rounded-small text-center [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
                                    <button type="button" hidden data-quantity-step="1" aria-label="เพิ่มจำนวน" class="quantity-step"><?= icon('plus') ?></button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary min-w-60 grow font-bold">
                                <span data-idle class="contents">เพิ่มลงตะกร้า<span data-dish-total hidden></span></span>
                                <span data-added hidden class="contents [&[hidden]]:hidden"><?= icon('check') ?>เพิ่มแล้ว</span>
                            </button>
                        </div>
                    </form>
                <?php endif ?>
            </div>
        </div>

        <?php if ($related): ?>
            <section aria-labelledby="related-title" class="mt-20 lg:mt-28">
                <h2 id="related-title" class="text-h2">เมนูอื่นที่น่าลอง</h2>
                <ul class="mt-6 grid grid-cols-2 gap-3 md:gap-4 lg:grid-cols-4">
                    <?php foreach ($related as $other) view('partials/menu/food-card', ['item' => $other, 'sizes' => '(min-width: 90rem) 302px, (min-width: 64rem) 22vw, 45vw']) ?>
                </ul>
            </section>
        <?php endif ?>
    </div>
</section>
