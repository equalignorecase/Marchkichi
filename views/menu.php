<?php
/** @var array $categories @var ?array $category @var string $keyword @var string $sort @var array $items */
$total = array_sum(array_column($categories, 'item_count'));
$links = [['slug' => null, 'name_th' => 'ทั้งหมด', 'item_count' => $total], ...$categories];
$selected = $category['slug'] ?? null;
$count = count($items);
$summary = $keyword !== '' ? "พบ $count เมนูสำหรับ “{$keyword}”" . ($category ? " ใน{$category['name_th']}" : '') : ($category['name_th'] ?? 'ทั้งหมด') . " $count เมนู";
?>
<section class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <div class="mx-auto max-w-content">
        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
            <h1 class="text-h2 font-semibold">เมนูอาหาร</h1>
            <form action="/menu" method="get" role="search" class="relative w-full md:w-90">
                <label for="menu-search" class="sr-only">ค้นหาเมนูอาหาร</label>
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center"><?= icon('search') ?></span>
                <input id="menu-search" name="q" type="text" inputmode="search" enterkeyhint="search" maxlength="100" value="<?= e($keyword) ?>" placeholder="ค้นหาเมนูอาหาร..." class="field w-full rounded-none pr-12 pl-8">
                <?php if ($keyword !== ''): ?>
                    <a href="<?= e(menu_url(['category' => $selected, 'sort' => $sort])) ?>" aria-label="ล้างคำค้นหา" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-standard hover:text-text-secondary-strong"><?= icon('x') ?></a>
                <?php endif ?>
                <?php if ($selected): ?><input type="hidden" name="category" value="<?= e($selected) ?>"><?php endif ?>
                <?php if ($sort !== 'recommended'): ?><input type="hidden" name="sort" value="<?= e($sort) ?>"><?php endif ?>
            </form>
        </div>

        <div class="mt-4 grid grid-cols-[minmax(0,1fr)] gap-4 lg:mt-12 lg:gap-12 lg:grid-cols-[14.5rem_minmax(0,1fr)]">
            <nav aria-labelledby="category-title" class="lg:sticky lg:top-28 lg:max-h-[calc(100dvh-8rem)] lg:self-start lg:overflow-y-auto">
                <h2 id="category-title" class="sr-only text-h3 font-semibold lg:not-sr-only lg:flex lg:h-12 lg:items-center">หมวดหมู่</h2>
                <ul data-category-list class="-mx-6 flex overflow-x-auto px-3 lg:mx-0 lg:mt-4 lg:block lg:px-0">
                    <?php foreach ($links as $link): $on = $link['slug'] === $selected ?>
                        <li class="shrink-0">
                            <a href="<?= e(menu_url(['q' => $keyword, 'category' => $link['slug'], 'sort' => $sort])) ?>" <?= $on ? 'aria-current="true"' : '' ?>
                               class="relative flex h-12 items-center justify-between gap-2 px-3 -outline-offset-2 transition-colors lg:px-4 <?= $on ? 'text-brand-primary after:absolute after:inset-x-3 after:bottom-0 after:h-0.5 after:bg-brand-primary lg:after:inset-y-0 lg:after:right-auto lg:after:left-0 lg:after:h-auto lg:after:w-0.5' : 'hover:bg-bg-subtle' ?>">
                                <?= e($link['name_th']) ?>
                                <span class="font-latin text-small font-normal <?= $on ? '' : 'text-text-secondary-strong' ?>"><?= e($link['item_count']) ?></span>
                            </a>
                        </li>
                    <?php endforeach ?>
                </ul>
            </nav>

            <div class="min-w-0">
                <div class="flex min-h-12 items-center justify-between gap-4">
                    <p class="min-w-0 wrap-anywhere text-text-secondary-strong"><?= e($summary) ?></p>
                    <form action="/menu" method="get" data-sort-form class="flex shrink-0 flex-wrap items-center justify-end gap-x-3">
                        <?php if ($keyword !== ''): ?><input type="hidden" name="q" value="<?= e($keyword) ?>"><?php endif ?>
                        <?php if ($selected): ?><input type="hidden" name="category" value="<?= e($selected) ?>"><?php endif ?>
                        <label for="menu-sort" class="sr-only text-text-secondary-strong md:not-sr-only">เรียงตาม</label>
                        <div class="relative">
                            <select id="menu-sort" name="sort" class="field w-38 appearance-none rounded-none pr-8">
                                <?php foreach (MenuRepository::SORTS as $value => $label): ?>
                                    <option value="<?= e($value) ?>" <?= $value === $sort ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach ?>
                            </select>
                            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center"><?= icon('chevron-down') ?></span>
                        </div>
                        <noscript><button class="btn btn-outline">เรียง</button></noscript>
                    </form>
                </div>

                <?php if ($items): ?>
                    <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 md:gap-x-6 lg:mt-6 xl:grid-cols-4">
                        <?php foreach ($items as $item) view('partials/food-card', ['item' => $item, 'sizes' => '(min-width: 90rem) 232px, (min-width: 80rem) 18vw, (min-width: 48rem) 30vw, 45vw']) ?>
                    </ul>
                <?php else: ?>
                    <?php view('partials/state', ['icon' => 'search', 'heading' => 'ไม่พบเมนูที่คุณค้นหา', 'body' => 'ลองค้นหาด้วยชื่ออาหารอื่น หรือเลือกดูเมนูทั้งหมด', 'actionLabel' => 'ดูเมนูทั้งหมด', 'actionUrl' => '/menu']) ?>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>
