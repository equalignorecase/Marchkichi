<?php
/** @var list<array<string, mixed>> $orders @var array<string, int> $counts @var string $filter @var string $keyword */
$tabs = [
    'all' => 'ทั้งหมด',
    'active' => 'กำลังดำเนินการ',
    'pending' => 'รอชำระเงิน',
    'delivered' => 'จัดส่งสำเร็จ',
    'cancelled' => 'ยกเลิก',
];
$tabUrl = static function (string $status) use ($keyword): string {
    $params = array_filter(['status' => $status === 'all' ? null : $status, 'q' => $keyword !== '' ? $keyword : null]);

    return '/admin/orders' . ($params ? '?' . http_build_query($params) : '');
};
?>
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-h2">จัดการออเดอร์</h1>
    <form action="/admin/orders" method="get" role="search" class="relative w-full sm:w-80">
        <?php if ($filter !== 'all'): ?><input type="hidden" name="status" value="<?= e($filter) ?>"><?php endif ?>
        <label for="admin-order-search" class="sr-only">ค้นหาออเดอร์</label>
        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-text-secondary-strong"><?= icon('search', 'size-4') ?></span>
        <input id="admin-order-search" name="q" type="text" value="<?= e($keyword) ?>" placeholder="ค้นหาเลขออเดอร์, ชื่อ, เบอร์..." class="h-11 w-full rounded-standard border border-border-default bg-bg-surface pr-10 pl-10 text-small transition-colors placeholder:text-text-secondary-strong hover:border-border-control">
        <?php if ($keyword !== ''): ?>
            <a href="<?= e($tabUrl($filter)) ?>" aria-label="ล้างคำค้นหา" class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-text-secondary-strong hover:text-text-primary"><?= icon('x', 'size-4') ?></a>
        <?php endif ?>
    </form>
</div>

<nav aria-label="กรองสถานะออเดอร์" class="mt-5 flex flex-wrap gap-2">
    <?php foreach ($tabs as $key => $label): $on = $filter === $key ?>
        <a href="<?= e($tabUrl($key)) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="inline-flex h-10 items-center gap-2 rounded-full border px-4 text-small transition-colors <?= $on ? 'border-brand-primary bg-brand-primary-soft font-bold text-brand-primary' : 'border-border-default bg-bg-surface text-text-secondary-strong hover:border-border-control hover:text-text-primary' ?>">
            <span><?= e($label) ?></span>
            <span class="tabular-nums opacity-80"><?= $counts[$key] ?></span>
        </a>
    <?php endforeach ?>
</nav>

<div class="mt-6 overflow-hidden rounded-card border border-border-default bg-bg-surface">
    <?php if (!$orders): ?>
        <div class="p-10 text-center">
            <p class="font-semibold">ไม่พบออเดอร์ตามเงื่อนไขนี้</p>
            <?php if ($keyword !== '' || $filter !== 'all'): ?>
                <p class="mt-3"><a href="/admin/orders" class="btn btn-outline h-10 px-4 text-small">ดูออเดอร์ทั้งหมด</a></p>
            <?php endif ?>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-small">
                <thead class="border-b border-border-default bg-bg-subtle/60 text-text-secondary-strong">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold whitespace-nowrap">ออเดอร์</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold">ลูกค้า / รายการอาหาร</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold whitespace-nowrap">การชำระเงิน</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold whitespace-nowrap">สถานะ</th>
                        <th scope="col" class="px-4 py-3.5 text-right font-semibold whitespace-nowrap">ยอดรวม</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-semibold whitespace-nowrap">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-default">
                    <?php foreach ($orders as $order):
                        $dishes = implode(', ', array_map(static fn (array $line): string => $line['item']['name_th'] . ' × ' . $line['quantity'], $order['lines']));
                    ?>
                        <tr class="transition-colors hover:bg-bg-subtle/40">
                            <td class="px-5 py-4 align-middle whitespace-nowrap">
                                <a href="/admin/orders/<?= e($order['reference']) ?>" class="link font-latin text-body font-bold"><?= e($order['reference']) ?></a>
                                <p class="text-text-secondary-strong"><?= e(thai_datetime($order['placed'])) ?></p>
                            </td>
                            <td class="max-w-xs px-4 py-4 align-middle">
                                <p class="font-semibold"><?= e($order['recipient']) ?> <span class="font-normal tabular-nums text-text-secondary-strong">(<?= e($order['phone']) ?>)</span></p>
                                <p class="truncate text-text-secondary-strong" title="<?= e($dishes) ?>"><?= e($dishes) ?></p>
                            </td>
                            <td class="px-4 py-4 align-middle whitespace-nowrap">
                                <p><?= e(OrderRepository::PAYMENT_METHODS[$order['payment_method']] ?? $order['payment_method']) ?></p>
                                <p class="text-text-secondary-strong"><?= e($order['payment_label']) ?></p>
                            </td>
                            <td class="px-4 py-4 align-middle whitespace-nowrap">
                                <?php view('partials/admin/order-badge', ['order' => $order]) ?>
                            </td>
                            <td class="px-4 py-4 text-right align-middle whitespace-nowrap text-body font-bold tabular-nums">
                                <?= e(baht($order['total'])) ?>
                            </td>
                            <td class="px-5 py-4 text-right align-middle whitespace-nowrap">
                                <a href="/admin/orders/<?= e($order['reference']) ?>" class="btn btn-outline h-9 px-3.5 text-small">ดู / อัปเดต</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>
