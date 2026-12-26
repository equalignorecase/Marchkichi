<?php
/** PromptPay page before the payment has gone through: unpaid, checking, failed or expired. Everything here is simulated. */
/** @var array $order */
$state = $order['state'];
$refresh = match ($state) {
    'checking' => OrderRepository::CHECKING_SECONDS,
    'unpaid' => $order['qr_seconds'],
    default => null,
};
?>
<section class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <div data-live data-status="<?= e($order['payment_label']) ?>" <?= $refresh !== null ? 'data-refresh="' . e($refresh) . '"' : '' ?> class="mx-auto max-w-content">
        <h1 class="text-h2">ชำระเงินผ่านพร้อมเพย์</h1>
        <div class="mt-8 grid gap-10 md:grid-cols-2 lg:gap-20">
            <div class="flex min-h-96 flex-col items-center justify-center rounded-card bg-bg-subtle p-6 text-center md:p-10">
                <?php if ($state === 'unpaid'): ?>
                    <div class="relative w-full max-w-64 rounded-card bg-bg-surface p-4">
                        <img src="<?= e(asset('images/brand/sample-qr.svg')) ?>" alt="QR Code ตัวอย่าง ใช้ชำระเงินจริงไม่ได้" width="290" height="290" class="w-full">
                        <span aria-hidden="true" class="absolute inset-0 flex items-center justify-center"><span class="rounded-small bg-brand-primary px-4 py-2 font-bold text-text-on-brand">ตัวอย่าง</span></span>
                    </div>
                    <p class="mt-6">QR Code หมดอายุใน <span data-countdown class="font-bold tabular-nums"><?= e(sprintf('%02d:%02d', intdiv($order['qr_seconds'], 60), $order['qr_seconds'] % 60)) ?></span></p>
                    <p class="text-small text-text-secondary-strong">สแกนไม่ได้จริง และไม่มีการตัดเงิน</p>
                <?php elseif ($state === 'checking'): ?>
                    <span class="animate-pulse text-text-secondary-strong"><?= icon('qr-code', 'size-10') ?></span>
                    <p class="mt-4 text-h3 font-bold">กำลังตรวจสอบการชำระเงิน</p>
                    <p class="mt-1 text-text-secondary-strong">ใช้เวลาไม่กี่วินาที</p>
                <?php else: ?>
                    <span class="text-status-error"><?= icon('circle-alert', 'size-10') ?></span>
                    <p class="mt-4 text-h3 font-bold"><?= e($order['payment_label']) ?></p>
                    <p class="mt-1 text-text-secondary-strong">รายการอาหารยังอยู่ครบ ขอ QR Code ใหม่แล้วลองอีกครั้ง</p>
                    <div class="mt-6 w-full max-w-64"><?php view('partials/order/order-action', ['order' => $order, 'action' => 'retry', 'label' => 'ขอ QR Code ใหม่', 'class' => 'btn-primary']) ?></div>
                <?php endif ?>
            </div>

            <div class="md:self-center">
                <dl class="space-y-2">
                    <div class="flex justify-between gap-4"><dt class="text-text-secondary-strong">หมายเลขออเดอร์</dt><dd class="font-latin font-bold"><?= e($order['reference']) ?></dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-text-secondary-strong">สถานะ</dt><dd><?= e($order['payment_label']) ?></dd></div>
                    <div class="mt-4 flex items-baseline justify-between gap-4 border-t border-border-default pt-4"><dt>ยอดชำระ</dt><dd class="text-h2 font-bold"><?= e(baht($order['total'])) ?></dd></div>
                </dl>
                <?php if ($state === 'unpaid'): ?>
                    <p class="mt-6">เปิดแอปพลิเคชันธนาคารของคุณ แล้วสแกน QR Code เพื่อชำระเงิน</p>
                    <div class="mt-6 rounded-card border border-border-default p-4 md:p-6">
                        <h2 class="font-bold">ทดลองผลการชำระเงิน</h2>
                        <p class="text-small text-text-secondary-strong">เว็บตัวอย่างไม่ได้เชื่อมกับธนาคาร เลือกผลที่อยากเห็น</p>
                        <div class="mt-4 space-y-3">
                            <?php view('partials/order/order-action', ['order' => $order, 'action' => 'pay', 'label' => 'จำลองว่าชำระสำเร็จ', 'class' => 'btn-primary']) ?>
                            <?php view('partials/order/order-action', ['order' => $order, 'action' => 'fail', 'label' => 'จำลองว่าชำระไม่สำเร็จ', 'class' => 'btn-outline']) ?>
                        </div>
                    </div>
                <?php endif ?>
                <p class="mt-4"><a href="/orders/<?= e($order['reference']) ?>" class="link inline-flex min-h-11 items-center">ดูรายละเอียดออเดอร์</a></p>
                <?php if ($refresh !== null): ?><noscript><p class="text-small text-text-secondary-strong">รีเฟรชหน้านี้เพื่อดูสถานะล่าสุด</p></noscript><?php endif ?>
            </div>
        </div>
    </div>
    <p data-live-status role="status" class="sr-only"></p>
</section>
