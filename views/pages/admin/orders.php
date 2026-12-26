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

<div class="mt-6 rounded-card border border-border-default bg-bg-surface">
    <?php if (!$orders): ?>
        <div class="p-10 text-center">
            <p class="font-semibold">ไม่พบออเดอร์ตามเงื่อนไขนี้</p>
            <?php if ($keyword !== '' || $filter !== 'all'): ?>
                <p class="mt-3"><a href="/admin/orders" class="btn btn-outline h-10 px-4 text-small">ดูออเดอร์ทั้งหมด</a></p>
            <?php endif ?>
        </div>
    <?php else: ?>
        <ul class="divide-y divide-border-default">
            <?php foreach ($orders as $order):
                $dishes = implode(', ', array_map(static fn (array $line): string => $line['item']['name_th'] . ' × ' . $line['quantity'], $order['lines']));
            ?>
                <li class="flex flex-col gap-4 p-5 transition-colors hover:bg-bg-subtle/50 md:flex-row md:items-center md:justify-between">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <a href="/admin/orders/<?= e($order['reference']) ?>" class="link font-latin text-lead font-bold"><?= e($order['reference']) ?></a>
                            <?php view('partials/admin/order-badge', ['order' => $order]) ?>
                            <span class="text-small text-text-secondary-strong"><?= e(OrderRepository::PAYMENT_METHODS[$order['payment_method']] ?? $order['payment_method']) ?> · <?= e($order['payment_label']) ?></span>
                        </div>
                        <p class="mt-1.5 truncate"><?= e($dishes) ?></p>
                        <p class="mt-1 text-small text-text-secondary-strong">
                            <?= e($order['recipient']) ?> (<span class="tabular-nums"><?= e($order['phone']) ?></span>) · <?= e(thai_datetime($order['placed'])) ?>
                        </p>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-t border-border-default pt-3 md:justify-end md:border-0 md:pt-0">
                        <p class="text-h3 font-bold tabular-nums"><?= e(baht($order['total'])) ?></p>
                        <a href="/admin/orders/<?= e($order['reference']) ?>" class="btn btn-outline h-10 px-4 text-small">ดู / อัปเดต</a>
                    </div>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</div>
