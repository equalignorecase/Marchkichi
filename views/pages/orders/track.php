<?php
/** @var array $order */
$state = $order['state'];
$step = $order['step'];
$last = count(OrderRepository::STATUSES) - 1;
$awaitsPayment = in_array($state, ['unpaid', 'failed', 'expired', 'checking'], true);
$refresh = match ($state) {
    'active' => $order['next_in'],
    'checking' => OrderRepository::CHECKING_SECONDS,
    'unpaid' => $order['qr_seconds'],
    default => null,
};
$autoStatus = (bool) ($order['is_auto_status'] ?? false);
$message = match ($state) {
    'cancelled' => 'ร้านจะไม่จัดเตรียมออเดอร์นี้',
    'delivered' => $autoStatus ? 'ส่งถึงเมื่อ ' . thai_time($order['step_times'][$last]) . ' ขอให้อร่อยกับมื้อนี้' : 'จัดส่งสำเร็จแล้ว ขอให้อร่อยกับมื้อนี้',
    'active' => $autoStatus ? 'ถึงประมาณ ' . thai_time($order['step_times'][$last]) : 'ร้านกำลังดำเนินการตามลำดับ หน้านี้จะอัปเดตสถานะอัตโนมัติ',
    'checking' => 'ใช้เวลาไม่กี่วินาที',
    default => 'ร้านจะเริ่มเตรียมอาหารหลังชำระเงิน',
};
?>
<section class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <div data-live data-status="<?= e($order['status_label']) ?>" <?= $refresh !== null ? 'data-refresh="' . e($refresh) . '"' : '' ?> class="mx-auto max-w-content">
        <div class="flex flex-wrap items-end justify-between gap-x-10 gap-y-4">
            <div>
                <p class="text-text-secondary-strong">ออเดอร์ <span class="font-latin font-bold text-text-primary"><?= e($order['reference']) ?></span> · <?= e(thai_datetime($order['placed'])) ?></p>
                <h1 class="mt-1 text-h2 lg:text-h1"><?= e($order['status_label']) ?></h1>
                <p class="mt-1 text-lead"><?= e($message) ?></p>
            </div>
            <?php if ($awaitsPayment && $state !== 'checking'): ?><a href="/orders/<?= e($order['reference']) ?>/payment" class="btn btn-primary font-bold">ไปหน้าชำระเงิน</a><?php endif ?>
        </div>

        <?php if ($step !== null && $state !== 'cancelled'): ?>
            <ol class="timeline mt-10">
                <?php foreach (OrderRepository::STATUSES as $index => $label): $done = $index < $step || $state === 'delivered'; $current = $index === $step ?>
                    <li class="timeline-step <?= $index <= $step ? 'is-reached' : '' ?>" <?= $current ? 'aria-current="step"' : '' ?>>
                        <span class="timeline-dot"><?= $done ? icon('check', 'size-4') : '' ?></span>
                        <span>
                            <span class="block <?= $current ? 'font-bold' : '' ?>"><?= e($label) ?></span>
                            <span class="block text-small text-text-secondary-strong">
                                <?php if ($autoStatus): ?>
                                    <?= $index <= $step ? e(thai_time($order['step_times'][$index])) : 'ประมาณ ' . e(thai_time($order['step_times'][$index])) ?>
                                <?php else: ?>
                                    <?= $done ? 'เสร็จแล้ว' : ($current ? 'กำลังดำเนินการ' : 'รอดำเนินการ') ?>
                                <?php endif ?>
                            </span>
                        </span>
                    </li>
                <?php endforeach ?>
            </ol>
            <?php if ($autoStatus): ?>
                <p class="mt-6 rounded-standard bg-bg-subtle px-4 py-3 text-small">สถานะนี้เป็นการจำลอง เดินเองตามเวลา ไม่มีการส่งอาหารจริง</p>
            <?php elseif (restaurant()['is_sample']): ?>
                <p class="mt-6 rounded-standard bg-bg-subtle px-4 py-3 text-small">เว็บนี้เป็นผลงานตัวอย่าง สถานะออเดอร์ควบคุมจากหน้าหลังบ้านของร้าน ไม่มีการส่งอาหารจริง</p>
            <?php endif ?>
        <?php endif ?>
        <?php if ($refresh !== null): ?><noscript><p class="mt-4">รีเฟรชหน้านี้เพื่อดูสถานะล่าสุด</p></noscript><?php endif ?>

        <div class="mt-12 border-t border-border-default pt-10"><?php view('partials/order/order-details', ['order' => $order]) ?></div>

        <?php if ($order['can_cancel']): ?>
            <div class="mt-10 max-w-64">
                <?php view('partials/order/order-action', [
                    'order' => $order,
                    'action' => 'cancel',
                    'label' => 'ยกเลิกออเดอร์',
                    'class' => 'btn-outline border-status-error text-status-error hover:bg-status-error hover:text-text-on-brand',
                    'confirm' => [
                        'title' => 'ยกเลิกออเดอร์ ' . $order['reference'] . '?',
                        'body' => 'ยกเลิกแล้วเปลี่ยนกลับไม่ได้ หากยังอยากสั่งต้องเริ่มออเดอร์ใหม่',
                        'ok' => 'ยืนยันการยกเลิก',
                    ],
                ]) ?>
            </div>
        <?php endif ?>
    </div>
    <p data-live-status role="status" class="sr-only"></p>
</section>
