<?php
/** @var list<array<string, mixed>> $categories @var string $category @var string $keyword @var list<array<string, mixed>> $items */
$filterUrl = static function (?string $cat) use ($keyword): string {
    $params = array_filter(['category' => $cat, 'q' => $keyword !== '' ? $keyword : null]);

    return '/admin/menu' . ($params ? '?' . http_build_query($params) : '');
};
?>
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-h2">จัดการเมนูอาหาร</h1>
        <p class="mt-1 text-small text-text-secondary-strong tabular-nums">แสดง <?= count($items) ?> เมนู</p>
    </div>
    <a href="/admin/menu/new" class="btn btn-primary h-11 px-5 text-small font-bold"><?= icon('plus', 'size-4') ?>เพิ่มเมนูใหม่</a>
</div>

<div class="mt-5 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <nav aria-label="กรองหมวดหมู่เมนู" class="flex flex-wrap gap-2">
        <a href="<?= e($filterUrl(null)) ?>" <?= $category === '' ? 'aria-current="page"' : '' ?> class="inline-flex h-10 items-center rounded-full border px-4 text-small transition-colors <?= $category === '' ? 'border-brand-primary bg-brand-primary-soft font-bold text-brand-primary' : 'border-border-default bg-bg-surface text-text-secondary-strong hover:border-border-control hover:text-text-primary' ?>">ทั้งหมด</a>
        <?php foreach ($categories as $cat): $on = $category === $cat['slug'] ?>
            <a href="<?= e($filterUrl($cat['slug'])) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="inline-flex h-10 items-center rounded-full border px-4 text-small transition-colors <?= $on ? 'border-brand-primary bg-brand-primary-soft font-bold text-brand-primary' : 'border-border-default bg-bg-surface text-text-secondary-strong hover:border-border-control hover:text-text-primary' ?>"><?= e($cat['name_th']) ?></a>
        <?php endforeach ?>
    </nav>

    <form action="/admin/menu" method="get" role="search" class="relative w-full md:w-72">
        <?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= e($category) ?>"><?php endif ?>
        <label for="admin-menu-search" class="sr-only">ค้นหาเมนูอาหาร</label>
        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-text-secondary-strong"><?= icon('search', 'size-4') ?></span>
        <input id="admin-menu-search" name="q" type="text" value="<?= e($keyword) ?>" placeholder="ค้นหาชื่อเมนูหรือ slug..." class="h-10 w-full rounded-standard border border-border-default bg-bg-surface pr-10 pl-10 text-small transition-colors placeholder:text-text-secondary-strong hover:border-border-control">
        <?php if ($keyword !== ''): ?>
            <a href="<?= e($filterUrl($category !== '' ? $category : null)) ?>" aria-label="ล้างคำค้นหา" class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-text-secondary-strong hover:text-text-primary"><?= icon('x', 'size-4') ?></a>
        <?php endif ?>
    </form>
</div>

<div class="mt-6 rounded-card border border-border-default bg-bg-surface">
    <?php if (!$items): ?>
        <div class="p-10 text-center">
            <p class="font-semibold">ไม่พบเมนูอาหารตามเงื่อนไขนี้</p>
            <p class="mt-3"><a href="/admin/menu" class="btn btn-outline h-10 px-4 text-small">ดูเมนูทั้งหมด</a></p>
        </div>
    <?php else: ?>
        <ul class="divide-y divide-border-default">
            <?php foreach ($items as $item): $available = (bool) $item['is_available'] ?>
                <li class="flex flex-col gap-4 p-4 md:flex-row md:items-center md:justify-between md:p-5">
                    <div class="flex min-w-0 flex-1 items-center gap-4">
                        <img src="<?= e(asset('images/dishes/' . $item['image'])) ?>" srcset="<?= e(srcset('dishes/' . $item['image'], 1000, DISH_WIDTHS)) ?>" sizes="64px" alt="" width="1000" height="1000" loading="lazy" class="size-16 shrink-0 rounded-small bg-bg-subtle object-cover <?= $available ? '' : 'opacity-45' ?>">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-bold"><?= e($item['name_th']) ?></p>
                                <span class="rounded-full px-2.5 py-0.5 text-small font-semibold <?= $available ? 'bg-status-success/10 text-status-success' : 'bg-bg-subtle text-text-secondary-strong' ?>"><?= $available ? 'พร้อมสั่ง' : 'หมดชั่วคราว' ?></span>
                                <?php if ($item['recommended_order'] !== null): ?><span class="rounded-full bg-brand-primary-soft px-2 py-0.5 text-small text-brand-primary">แนะนำ #<?= (int) $item['recommended_order'] ?></span><?php endif ?>
                                <?php if ($item['popular_order'] !== null): ?><span class="rounded-full bg-bg-subtle px-2 py-0.5 text-small text-text-secondary-strong">ยอดนิยม #<?= (int) $item['popular_order'] ?></span><?php endif ?>
                            </div>
                            <p class="mt-0.5 text-small text-text-secondary-strong">
                                <?= e($item['category_name']) ?> · <span class="font-latin"><?= e($item['slug']) ?></span>
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-border-default pt-3 md:justify-end md:border-0 md:pt-0">
                        <p class="mr-2 text-h3 font-bold tabular-nums"><?= e(baht($item['price'])) ?></p>

                        <form action="/admin/menu" method="post">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
                            <input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/admin/menu') ?>">
                            <button type="submit" class="btn btn-outline h-9 px-3.5 text-small"><?= $available ? 'ตั้งเป็นหมด' : 'เปิดขาย' ?></button>
                        </form>

                        <a href="/admin/menu/<?= (int) $item['id'] ?>/edit" class="btn btn-outline h-9 px-3.5 text-small">แก้ไข</a>

                        <details class="relative">
                            <summary class="flex h-9 cursor-pointer list-none items-center rounded-standard px-2.5 text-small text-text-secondary-strong transition-colors hover:bg-bg-subtle hover:text-status-error">ลบ</summary>
                            <div class="absolute right-0 z-10 mt-2 w-56 rounded-card border border-border-default bg-bg-surface p-4 shadow-overlay">
                                <p class="text-small">ลบ “<?= e($item['name_th']) ?>” ออกจากเมนู? (ประวัติออเดอร์เดิมจะไม่หาย)</p>
                                <form action="/admin/menu" method="post" class="mt-3">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
                                    <input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/admin/menu') ?>">
                                    <button type="submit" class="btn btn-primary h-9 w-full text-small">ยืนยันลบเมนู</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</div>
