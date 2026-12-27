<?php
/** @var array $categories @var ?array $category @var string $keyword @var string $sort @var array $items */
$links = [['slug' => null, 'name_th' => 'ทั้งหมด'], ...$categories];
$selected = $category['slug'] ?? null;
$count = count($items);
$summary = $keyword !== '' ? "พบ $count เมนูสำหรับ “{$keyword}”" . ($category ? " ใน{$category['name_th']}" : '') : ($category['name_th'] ?? 'ทั้งหมด') . " $count เมนู";
?>
<section data-menu-page class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <div class="mx-auto max-w-content">
        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
            <h1 class="text-h2">เมนูอาหาร</h1>
            <form action="/menu" method="get" role="search" data-menu-search class="relative w-full md:w-90">
                <label for="menu-search" class="sr-only">ค้นหาเมนูอาหาร</label>
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center"><?= icon('search') ?></span>
                <input id="menu-search" name="q" type="text" inputmode="search" enterkeyhint="search" maxlength="100" autocomplete="off" value="<?= e($keyword) ?>" placeholder="ค้นหาเมนูอาหาร..." class="field w-full rounded-none pr-12 pl-8">
                <a href="<?= e(menu_url(['category' => $selected, 'sort' => $sort])) ?>" data-menu-clear <?= $keyword === '' ? 'hidden' : '' ?> aria-label="ล้างคำค้นหา" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-standard hover:text-text-secondary-strong [&[hidden]]:hidden"><?= icon('x') ?></a>
                <input type="hidden" name="category" value="<?= e($selected ?? '') ?>" <?= $selected ? '' : 'disabled' ?>>
                <input type="hidden" name="sort" value="<?= e($sort) ?>" <?= $sort !== 'recommended' ? '' : 'disabled' ?>>
            </form>
        </div>

        <div data-menu-results data-summary="<?= e($summary) ?>" class="transition-opacity aria-busy:opacity-60">
            <?php // Categories and sorting share one line on wide screens, unless a search summary needs the room. ?>
            <div class="mt-4 lg:mt-10 <?= $keyword === '' ? 'xl:flex xl:items-center xl:gap-10' : '' ?>">
                <nav aria-label="หมวดหมู่" class="min-w-0 xl:flex-1">
                    <ul data-category-list class="-mx-6 flex overflow-x-auto px-3 lg:-mx-3 lg:px-0">
                        <?php foreach ($links as $link): $on = $link['slug'] === $selected ?>
                            <li class="shrink-0">
                                <a href="<?= e(menu_url(['q' => $keyword, 'category' => $link['slug'], 'sort' => $sort])) ?>" data-menu-category <?= $on ? 'aria-current="true"' : '' ?>
                                   class="relative flex h-12 items-center px-3 -outline-offset-2 transition-colors <?= $on ? 'after:absolute after:inset-x-3 after:bottom-1.5 after:h-0.5 after:bg-brand-primary' : 'text-text-secondary-strong hover:text-text-primary' ?>"><?= e($link['name_th']) ?></a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </nav>
                <div class="flex min-h-12 items-center justify-between gap-4">
                    <p class="min-w-0 wrap-anywhere text-text-secondary-strong <?= $keyword === '' ? 'xl:sr-only' : '' ?>"><?= e($summary) ?></p>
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
            </div>

            <?php if ($items): ?>
                <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 md:gap-x-6 lg:mt-8 lg:grid-cols-4">
                    <?php foreach ($items as $item) view('partials/menu/food-card', ['item' => $item, 'level' => 'h2', 'reveal' => true, 'sizes' => '(min-width: 90rem) 302px, (min-width: 64rem) 22vw, (min-width: 48rem) 30vw, 45vw']) ?>
                </ul>
            <?php else: ?>
                <?php view('partials/ui/state', ['icon' => 'search', 'heading' => 'ไม่พบเมนูที่คุณค้นหา', 'body' => 'ลองค้นหาด้วยชื่ออาหารอื่น หรือเลือกดูเมนูทั้งหมด', 'actionLabel' => 'ดูเมนูทั้งหมด', 'actionUrl' => '/menu']) ?>
            <?php endif ?>
        </div>
        <p data-menu-status role="status" aria-live="polite" class="sr-only"></p>
    </div>
</section>
