<?php
/** @var array<string, mixed> $stats */
$counts = $stats['counts'];
?>
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-h2">ภาพรวมร้าน</h1>
        <p class="mt-1 text-small text-text-secondary-strong">
            สถานะออเดอร์: <?= restaurant()['auto_order_status'] ? 'โหมดจำลองเดินเวลาอัตโนมัติ (แอดมินกดเลื่อนได้)' : 'ควบคุมโดยแอดมิน (Manual)' ?>
        </p>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="/admin/orders" class="btn btn-outline h-10 px-4 text-small">จัดการออเดอร์</a>
        <a href="/admin/menu/new" class="btn btn-primary h-10 px-4 text-small"><?= icon('plus', 'size-4') ?>เพิ่มเมนูใหม่</a>
    </div>
</div>

<dl class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-card border border-border-default bg-bg-surface p-5">
        <dt class="text-small text-text-secondary-strong">ยอดขายวันนี้</dt>
        <dd class="mt-2 text-h2 font-bold tabular-nums"><?= e(baht($stats['today_sales'])) ?></dd>
        <p class="mt-1 text-small text-text-secondary-strong tabular-nums"><?= $stats['today_orders'] ?> ออเดอร์ที่ยืนยันแล้ว</p>
    </div>
    <div class="rounded-card border border-border-default bg-bg-surface p-5">
        <dt class="text-small text-text-secondary-strong">ยอดขายรวมทั้งหมด</dt>
        <dd class="mt-2 text-h2 font-bold tabular-nums"><?= e(baht($stats['total_sales'])) ?></dd>
        <p class="mt-1 text-small text-text-secondary-strong tabular-nums">จาก <?= $counts['active'] + $counts['delivered'] ?> ออเดอร์</p>
    </div>
    <div class="rounded-card border border-border-default bg-bg-surface p-5">
        <dt class="text-small text-text-secondary-strong">กำลังดำเนินการ</dt>
        <dd class="mt-2 text-h2 font-bold text-brand-primary tabular-nums"><?= $counts['active'] ?></dd>
        <p class="mt-1 text-small text-text-secondary-strong tabular-nums">รอชำระเงิน <?= $counts['pending'] ?> รายการ</p>
    </div>
    <div class="rounded-card border border-border-default bg-bg-surface p-5">
        <dt class="text-small text-text-secondary-strong">จัดส่งสำเร็จ</dt>
        <dd class="mt-2 text-h2 font-bold text-status-success tabular-nums"><?= $counts['delivered'] ?></dd>
        <p class="mt-1 text-small text-text-secondary-strong tabular-nums">ยกเลิก <?= $counts['cancelled'] ?> รายการ</p>
    </div>
</dl>

<div class="mt-8 grid gap-6 xl:grid-cols-[minmax(0,1fr)_21rem] xl:items-start">
    <section aria-labelledby="recent-orders-heading" class="rounded-card border border-border-default bg-bg-surface p-6">
        <div class="flex items-center justify-between gap-4">
            <h2 id="recent-orders-heading" class="text-h3 font-bold">ออเดอร์ล่าสุด</h2>
            <a href="/admin/orders" class="link text-small text-text-secondary-strong hover:text-text-primary">ดูทั้งหมด</a>
        </div>

        <?php if (!$stats['recent_orders']): ?>
            <p class="mt-6 text-small text-text-secondary-strong">ยังไม่มีคำสั่งซื้อในระบบ</p>
        <?php else: ?>
            <ul class="mt-4 divide-y divide-border-default">
                <?php foreach ($stats['recent_orders'] as $order): ?>
                    <li class="flex flex-wrap items-center justify-between gap-4 py-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <a href="/admin/orders/<?= e($order['reference']) ?>" class="link font-latin font-bold"><?= e($order['reference']) ?></a>
                                <?php view('partials/admin/order-badge', ['order' => $order]) ?>
                            </div>
                            <p class="mt-1 text-small text-text-secondary-strong">
                                <?= e($order['recipient']) ?> · <?= count($order['lines']) ?> รายการ · <?= e(thai_datetime($order['placed'])) ?>
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <p class="font-bold tabular-nums"><?= e(baht($order['total'])) ?></p>
                            <a href="/admin/orders/<?= e($order['reference']) ?>" class="btn btn-outline h-9 px-3.5 text-small">จัดการ</a>
                        </div>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </section>

    <div class="space-y-6">
        <section aria-labelledby="top-dishes-heading" class="rounded-card border border-border-default bg-bg-surface p-6">
            <h2 id="top-dishes-heading" class="text-h3 font-bold">เมนูขายดี</h2>
            <?php if (!$stats['top_dishes']): ?>
                <p class="mt-4 text-small text-text-secondary-strong">ยังไม่มีข้อมูลการขาย</p>
            <?php else: ?>
                <ol class="mt-4 divide-y divide-border-default text-small">
                    <?php foreach ($stats['top_dishes'] as $index => $dish): ?>
                        <li class="flex items-center justify-between gap-3 py-3">
                            <span class="min-w-0 truncate"><span class="mr-2 font-latin font-bold text-text-secondary-strong"><?= $index + 1 ?>.</span><?= e($dish['name_th']) ?></span>
                            <span class="shrink-0 text-right tabular-nums">
                                <span class="font-semibold"><?= $dish['quantity'] ?> จาน</span>
                                <span class="block text-text-secondary-strong"><?= e(baht($dish['revenue'])) ?></span>
                            </span>
                        </li>
                    <?php endforeach ?>
                </ol>
            <?php endif ?>
        </section>

        <section aria-labelledby="sold-out-heading" class="rounded-card border border-border-default bg-bg-surface p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 id="sold-out-heading" class="text-h3 font-bold">เมนูหมดชั่วคราว</h2>
                <span class="rounded-full bg-bg-subtle px-2.5 py-0.5 text-small font-semibold tabular-nums"><?= count($stats['sold_out']) ?></span>
            </div>
            <?php if (!$stats['sold_out']): ?>
                <p class="mt-4 text-small text-status-success">ทุกเมนูพร้อมสั่ง</p>
            <?php else: ?>
                <ul class="mt-4 divide-y divide-border-default text-small">
                    <?php foreach ($stats['sold_out'] as $item): ?>
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate font-semibold"><?= e($item['name_th']) ?></p>
                                <p class="text-text-secondary-strong"><?= e($item['category_name']) ?></p>
                            </div>
                            <form action="/admin/menu" method="post">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
                                <input type="hidden" name="return_to" value="/admin">
                                <button type="submit" class="btn btn-outline h-9 px-3 text-small">เปิดขาย</button>
                            </form>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
        </section>
    </div>
</div>
