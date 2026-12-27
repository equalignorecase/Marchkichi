<?php
/**
 * @var array $item @var list<array{id: string, name_th: string, price: float, categories: list<string>, is_available: bool}> $toppings
 * @var list<string> $specialPresets @var list<array> $related
 */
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
            <div class="aspect-square overflow-hidden rounded-card bg-bg-subtle md:sticky md:top-28 md:self-start">
                <img src="<?= e(asset('images/dishes/' . $item['image'])) ?>" srcset="<?= e(srcset('dishes/' . $item['image'], 1000, DISH_WIDTHS)) ?>" sizes="(min-width: 90rem) 600px, (min-width: 48rem) 45vw, 90vw" alt="<?= e($item['name_th']) ?>" width="1000" height="1000" fetchpriority="high" class="size-full object-cover <?= $available ? '' : 'opacity-50' ?>">
            </div>

            <div class="md:self-start">
                <h1 class="text-h2 lg:text-h1"><?= e($item['name_th']) ?></h1>
                <?php if ($item['name_en'] !== ''): ?><p lang="en" class="font-latin text-text-secondary-strong"><?= e($item['name_en']) ?></p><?php endif ?>
                <p class="mt-4 max-w-[60ch] text-lead"><?= e($item['description_th']) ?></p>
                <p class="mt-5 text-h2 font-bold tabular-nums"><?= e(baht($item['price'])) ?></p>

                <?php if (!$available): ?>
                    <p class="mt-2 flex items-center gap-2 text-status-error"><?= icon('circle-alert') ?>หมดแล้ว สั่งไม่ได้ในขณะนี้</p>
                    <a href="/menu" class="btn btn-outline mt-8">เลือกเมนูอื่น</a>
                <?php else: ?>
                    <p class="mt-2 flex items-center gap-2 text-status-success"><?= icon('circle-check') ?>พร้อมสั่ง</p>
                    <form action="/cart/items" method="post" data-add-to-cart data-dish-form data-price="<?= e($item['price']) ?>" class="mt-8 space-y-8">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="item_id" value="<?= e($item['id']) ?>">
                        <input type="hidden" name="return_to" value="/menu/<?= e($item['slug']) ?>">

                        <?php if ($toppings): ?>
                            <fieldset>
                                <div class="flex items-baseline justify-between gap-4">
                                    <legend class="text-h3 font-bold">เพิ่ม Topping</legend>
                                    <span class="text-small text-text-secondary-strong">เลือกได้หลายอย่าง</span>
                                </div>
                                <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                                    <?php foreach ($toppings as $topping): ?>
                                        <label class="flex cursor-pointer items-center justify-between gap-3 rounded-standard border border-border-default bg-bg-surface px-3.5 py-3 text-small transition-colors hover:border-border-control has-checked:border-brand-primary has-checked:bg-brand-primary-soft">
                                            <span class="flex min-w-0 items-center gap-2.5">
                                                <input type="checkbox" name="toppings[]" value="<?= e($topping['id']) ?>" data-topping-price="<?= e($topping['price']) ?>" class="size-4.5 shrink-0 accent-brand-primary">
                                                <span class="truncate font-medium"><?= e($topping['name_th']) ?></span>
                                            </span>
                                            <span class="shrink-0 font-semibold tabular-nums text-text-secondary-strong">+<?= e(baht($topping['price'])) ?></span>
                                        </label>
                                    <?php endforeach ?>
                                </div>
                            </fieldset>
                        <?php endif ?>

                        <fieldset>
                            <legend class="text-h3 font-bold">ความต้องการพิเศษ</legend>
                            <?php if ($specialPresets): ?>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    <?php foreach ($specialPresets as $preset): ?>
                                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-border-default bg-bg-surface px-3.5 py-2 text-small transition-colors hover:border-border-control has-checked:border-brand-primary has-checked:bg-brand-primary-soft has-checked:font-semibold has-checked:text-brand-primary">
                                            <input type="checkbox" name="special_presets[]" value="<?= e($preset) ?>" class="sr-only">
                                            <span><?= e($preset) ?></span>
                                        </label>
                                    <?php endforeach ?>
                                </div>
                            <?php endif ?>
                            <div class="mt-4">
                                <label for="note" class="block text-small text-text-secondary-strong">ระบุความต้องการพิเศษเพิ่มเติม (ถ้ามี)</label>
                                <input id="note" name="note" type="text" maxlength="120" value="" placeholder="เช่น แพ้ถั่ว, ขอซอสแยก, เพิ่มขิงดอง" autocomplete="off" class="field w-full rounded-none">
                            </div>
                        </fieldset>

                        <div class="flex flex-wrap items-end gap-4 border-t border-border-default pt-6">
                            <div>
                                <label for="quantity" class="block">จำนวน</label>
                                <div class="mt-2 flex h-12 w-fit items-center rounded-standard border border-border-control">
                                    <button type="button" hidden data-quantity-step="-1" aria-label="ลดจำนวน" class="quantity-step"><?= icon('minus') ?></button>
                                    <input id="quantity" name="quantity" type="number" inputmode="numeric" min="1" max="<?= Cart::MAX_PER_ITEM ?>" value="1" required class="h-full w-14 rounded-small text-center [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
                                    <button type="button" hidden data-quantity-step="1" aria-label="เพิ่มจำนวน" class="quantity-step"><?= icon('plus') ?></button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary min-w-60 grow font-bold">
                                <span data-idle class="contents">เพิ่มลงตะกร้า<span data-dish-total hidden class="tabular-nums"></span></span>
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
