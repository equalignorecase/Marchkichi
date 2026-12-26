<?php
/** @var array $categories @var ?array $category @var string $keyword @var string $sort @var array $items */
$total = array_sum(array_column($categories, 'item_count'));
$links = [['slug' => null, 'name_th' => 'ทั้งหมด', 'item_count' => $total], ...$categories];
$selected = $category['slug'] ?? null;
$count = count($items);
$summary = $keyword !== '' ? "พบ $count เมนูสำหรับ “{$keyword}”" . ($category ? " ใน{$category['name_th']}" : '') : ($category['name_th'] ?? 'ทั้งหมด') . " $count เมนู";
?>
<section class="px-6 pt-16 pb-24 lg:px-20">
    <div class="mx-auto max-w-content">
        <div class="flex flex-wrap items-center justify-between gap-6">
            <h1 class="text-h1 font-semibold">เมนูอาหาร</h1>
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

        <div class="mt-12 grid grid-cols-[minmax(0,1fr)] gap-12 lg:grid-cols-[14.5rem_minmax(0,1fr)]">
            <nav aria-labelledby="category-title" class="lg:sticky lg:top-28 lg:max-h-[calc(100dvh-8rem)] lg:self-start lg:overflow-y-auto">
                <h2 id="category-title" class="flex h-12 items-center text-h4 font-semibold">หมวดหมู่</h2>
                <ul class="mt-4 flex overflow-x-auto lg:block">
                    <?php foreach ($links as $link): $on = $link['slug'] === $selected ?>
                        <li class="shrink-0">
                            <a href="<?= e(menu_url(['q' => $keyword, 'category' => $link['slug'], 'sort' => $sort])) ?>" <?= $on ? 'aria-current="true"' : '' ?>
                               class="flex h-12 items-center justify-between gap-2 border-b-2 px-4 -outline-offset-2 transition-colors lg:border-b-0 lg:border-l-2 lg:pl-3.5 <?= $on ? 'border-brand-primary text-brand-primary' : 'border-transparent hover:bg-bg-subtle' ?>">
                                <?= e($link['name_th']) ?>
                                <span class="font-latin text-small font-normal <?= $on ? '' : 'text-text-secondary-strong' ?>"><?= e($link['item_count']) ?></span>
                            </a>
                        </li>
                    <?php endforeach ?>
                </ul>
            </nav>

            <div class="min-w-0">
                <div class="flex min-h-12 flex-wrap items-center justify-between gap-6">
                    <p class="text-text-secondary-strong"><?= e($summary) ?></p>
                    <form action="/menu" method="get" data-sort-form class="flex items-center gap-2">
                        <?php if ($keyword !== ''): ?><input type="hidden" name="q" value="<?= e($keyword) ?>"><?php endif ?>
                        <?php if ($selected): ?><input type="hidden" name="category" value="<?= e($selected) ?>"><?php endif ?>
                        <div class="relative">
                            <select name="sort" aria-label="เรียงตาม" class="field w-60 appearance-none rounded-none pr-8">
                                <?php foreach (MenuRepository::SORTS as $value => $label): ?>
                                    <option value="<?= e($value) ?>" <?= $value === $sort ? 'selected' : '' ?>>เรียงตาม<?= e(str_starts_with($label, 'ราคา') || str_starts_with($label, 'ชื่อ') ? $label : ": $label") ?></option>
                                <?php endforeach ?>
                            </select>
                            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center"><?= icon('chevron-down') ?></span>
                        </div>
                        <noscript><button class="btn btn-outline">เรียง</button></noscript>
                    </form>
                </div>

                <?php if ($items): ?>
                    <ul class="mt-6 grid gap-x-6 gap-y-12 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">
                        <?php foreach ($items as $item) view('partials/food-card', ['item' => $item]) ?>
                    </ul>
                <?php else: ?>
                    <?php view('partials/state', ['icon' => 'search', 'heading' => 'ไม่พบเมนูที่คุณค้นหา', 'body' => 'ลองค้นหาด้วยชื่ออาหารอื่น หรือเลือกดูเมนูทั้งหมด', 'actionLabel' => 'ดูเมนูทั้งหมด', 'actionUrl' => '/menu']) ?>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>
