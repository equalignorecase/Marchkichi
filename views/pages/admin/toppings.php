<?php
/**
 * @var list<array<string, mixed>> $categories @var array<string, string> $categoryNames
 * @var string $category @var string $keyword @var list<array<string, mixed>> $toppings
 */
$filterUrl = static function (?string $cat) use ($keyword): string {
    $params = array_filter(['category' => $cat, 'q' => $keyword !== '' ? $keyword : null]);

    return '/admin/toppings' . ($params ? '?' . http_build_query($params) : '');
};
?>
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-h2">จัดการ Topping</h1>
        <p class="mt-1 text-small text-text-secondary-strong tabular-nums">แสดง <?= count($toppings) ?> รายการ (บันทึกใน <code class="font-latin">config/toppings.php</code>)</p>
    </div>
    <a href="/admin/toppings/new" class="btn btn-primary h-11 px-5 text-small font-bold"><?= icon('plus', 'size-4') ?>เพิ่ม Topping ใหม่</a>
</div>

<div class="mt-5 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <nav aria-label="กรองหมวดหมู่ Topping" class="flex flex-wrap gap-2">
        <a href="<?= e($filterUrl(null)) ?>" <?= $category === '' ? 'aria-current="page"' : '' ?> class="inline-flex h-10 items-center rounded-full border px-4 text-small transition-colors <?= $category === '' ? 'border-brand-primary bg-brand-primary-soft font-bold text-brand-primary' : 'border-border-default bg-bg-surface text-text-secondary-strong hover:border-border-control hover:text-text-primary' ?>">ทั้งหมด</a>
        <?php foreach ($categories as $cat): $on = $category === $cat['slug'] ?>
            <a href="<?= e($filterUrl($cat['slug'])) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="inline-flex h-10 items-center rounded-full border px-4 text-small transition-colors <?= $on ? 'border-brand-primary bg-brand-primary-soft font-bold text-brand-primary' : 'border-border-default bg-bg-surface text-text-secondary-strong hover:border-border-control hover:text-text-primary' ?>"><?= e($cat['name_th']) ?></a>
        <?php endforeach ?>
    </nav>

    <form action="/admin/toppings" method="get" role="search" class="relative w-full md:w-72">
        <?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= e($category) ?>"><?php endif ?>
        <label for="admin-topping-search" class="sr-only">ค้นหา Topping</label>
        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-text-secondary-strong"><?= icon('search', 'size-4') ?></span>
        <input id="admin-topping-search" name="q" type="text" value="<?= e($keyword) ?>" placeholder="ค้นหาชื่อหรือรหัส..." class="h-10 w-full rounded-standard border border-border-default bg-bg-surface pr-10 pl-10 text-small transition-colors placeholder:text-text-secondary-strong hover:border-border-control">
        <?php if ($keyword !== ''): ?>
            <a href="<?= e($filterUrl($category !== '' ? $category : null)) ?>" aria-label="ล้างคำค้นหา" class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-text-secondary-strong hover:text-text-primary"><?= icon('x', 'size-4') ?></a>
        <?php endif ?>
    </form>
</div>

<div class="mt-6 overflow-hidden rounded-card border border-border-default bg-bg-surface">
    <?php if (!$toppings): ?>
        <div class="p-10 text-center">
            <p class="font-semibold">ไม่พบ Topping ตามเงื่อนไขนี้</p>
            <?php if ($keyword !== '' || $category !== ''): ?>
                <p class="mt-3"><a href="/admin/toppings" class="btn btn-outline h-10 px-4 text-small">ดู Topping ทั้งหมด</a></p>
            <?php endif ?>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-small">
                <thead class="border-b border-border-default bg-bg-subtle/60 text-text-secondary-strong">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Topping</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold">ใช้ได้กับหมวดหมู่</th>
                        <th scope="col" class="px-4 py-3.5 text-right font-semibold whitespace-nowrap">ราคาบวกเพิ่ม</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold whitespace-nowrap">สถานะ</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-semibold whitespace-nowrap">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-default">
                    <?php foreach ($toppings as $topping): $available = (bool) $topping['is_available'] ?>
                        <tr class="transition-colors hover:bg-bg-subtle/40">
                            <td class="px-5 py-3.5 align-middle">
                                <p class="text-body font-bold"><?= e($topping['name_th']) ?></p>
                                <p class="font-latin text-text-secondary-strong"><?= e($topping['id']) ?></p>
                            </td>
                            <td class="px-4 py-3.5 align-middle">
                                <div class="flex flex-wrap gap-1.5">
                                    <?php foreach ($topping['categories'] as $slug): ?>
                                        <span class="rounded-full bg-bg-subtle px-2.5 py-0.5 text-xs text-text-secondary-strong"><?= e($categoryNames[$slug] ?? $slug) ?></span>
                                    <?php endforeach ?>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-right align-middle whitespace-nowrap text-body font-bold tabular-nums">
                                +<?= e(baht($topping['price'])) ?>
                            </td>
                            <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 font-semibold <?= $available ? 'bg-status-success/10 text-status-success' : 'bg-bg-subtle text-text-secondary-strong' ?>"><?= $available ? 'พร้อมสั่ง' : 'หมดชั่วคราว' ?></span>
                            </td>
                            <td class="px-5 py-3.5 text-right align-middle whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <form action="/admin/toppings" method="post">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="toggle">
                                        <input type="hidden" name="topping_id" value="<?= e($topping['id']) ?>">
                                        <input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/admin/toppings') ?>">
                                        <button type="submit" class="btn btn-outline h-9 min-w-22 px-3 text-small"><?= $available ? 'ตั้งเป็นหมด' : 'เปิดขาย' ?></button>
                                    </form>
                                    <a href="/admin/toppings/<?= e($topping['id']) ?>/edit" class="btn btn-outline h-9 min-w-16 px-3.5 text-small">แก้ไข</a>
                                    <form action="/admin/toppings" method="post" data-confirm-title="ลบ Topping?" data-confirm-body="ลบ “<?= e($topping['name_th']) ?>” ออกจากตัวเลือกเสริม ออเดอร์เก่าที่สั่งไปแล้วจะไม่ถูกกระทบ" data-confirm-ok="ยืนยันลบ">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="topping_id" value="<?= e($topping['id']) ?>">
                                        <input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/admin/toppings') ?>">
                                        <button type="submit" class="btn h-9 min-w-14 border-status-error/30 bg-brand-primary-soft/60 px-3.5 text-small font-semibold text-status-error hover:border-status-error hover:bg-status-error hover:text-text-on-brand">ลบ</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>
