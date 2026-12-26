<?php /** @var ?array<string, mixed> $order */ ?>
<p><a href="/admin/orders" class="link inline-flex min-h-11 items-center text-small text-text-secondary-strong hover:text-text-primary">← กลับไปรายการออเดอร์</a></p>

<?php if ($order === null): ?>
    <div class="mt-4 rounded-card border border-border-default bg-bg-surface p-10 text-center">
        <h1 class="text-h3 font-bold">ไม่พบออเดอร์นี้</h1>
        <p class="mt-2 text-small text-text-secondary-strong">ตรวจสอบหมายเลขออเดอร์อีกครั้ง หรือกลับไปเลือกจากรายการออเดอร์</p>
    </div>
<?php else:
    $state = $order['state'];
    $step = $order['step'];
    $lastStep = count(OrderRepository::STATUSES) - 1;
    $awaitsPayment = in_array($state, ['unpaid', 'failed', 'expired', 'checking'], true);
?>
    <div class="mt-2 flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-latin text-h2 font-bold"><?= e($order['reference']) ?></h1>
                <?php view('partials/admin/order-badge', ['order' => $order]) ?>
            </div>
            <p class="mt-1 text-small text-text-secondary-strong">
                สั่งเมื่อ <?= e(thai_datetime($order['placed'])) ?> · บัญชี <?= e($order['customer_name']) ?> (<span class="font-latin"><?= e($order['customer_email']) ?></span>)
            </p>
        </div>
        <a href="/orders/<?= e($order['reference']) ?>" target="_blank" class="btn btn-outline h-10 px-4 text-small">ดูหน้าลูกค้า</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start">
        <div class="space-y-6">
            <section aria-labelledby="admin-items-heading" class="rounded-card border border-border-default bg-bg-surface p-6">
                <h2 id="admin-items-heading" class="text-h3 font-bold">รายการอาหาร</h2>
                <div class="mt-4"><?php view('partials/order/order-items', ['lines' => $order['lines']]) ?></div>
                <div class="mt-6 border-t border-border-default pt-6"><?php view('partials/order/order-totals', ['subtotal' => (float) $order['subtotal'], 'deliveryFee' => (float) $order['delivery_fee'], 'total' => (float) $order['total']]) ?></div>
            </section>

            <section aria-labelledby="admin-delivery-heading" class="rounded-card border border-border-default bg-bg-surface p-6">
                <h2 id="admin-delivery-heading" class="text-h3 font-bold">ข้อมูลผู้รับและการจัดส่ง</h2>
                <dl class="mt-4 grid gap-4 text-small sm:grid-cols-2">
                    <div>
                        <dt class="text-text-secondary-strong">ผู้รับ</dt>
                        <dd class="mt-0.5 text-body font-semibold"><?= e($order['recipient']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-text-secondary-strong">เบอร์โทรศัพท์</dt>
                        <dd class="mt-0.5 text-body tabular-nums"><?= e($order['phone']) ?></dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-text-secondary-strong">ที่อยู่จัดส่ง</dt>
                        <dd class="mt-0.5 text-body"><?= e(AddressRepository::format($order)) ?></dd>
                    </div>
                    <?php if ($order['delivery_note'] !== ''): ?>
                        <div class="sm:col-span-2">
                            <dt class="text-text-secondary-strong">หมายเหตุการจัดส่ง</dt>
                            <dd class="mt-0.5 text-body"><?= e($order['delivery_note']) ?></dd>
                        </div>
                    <?php endif ?>
                    <div>
                        <dt class="text-text-secondary-strong">วิธีชำระเงิน</dt>
                        <dd class="mt-0.5 text-body"><?= e(OrderRepository::PAYMENT_METHODS[$order['payment_method']] ?? $order['payment_method']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-text-secondary-strong">สถานะการชำระเงิน</dt>
                        <dd class="mt-0.5 text-body"><?= e($order['payment_label']) ?></dd>
                    </div>
                </dl>
            </section>
        </div>

        <aside aria-labelledby="admin-status-heading" class="rounded-card border border-border-default bg-bg-surface p-6 lg:sticky lg:top-8">
            <h2 id="admin-status-heading" class="text-h3 font-bold">จัดการสถานะออเดอร์</h2>

            <?php if ($state === 'cancelled'): ?>
                <p class="mt-4 rounded-standard bg-bg-subtle px-4 py-3 text-small text-text-secondary-strong">ออเดอร์นี้ถูกยกเลิกแล้ว ไม่สามารถเปลี่ยนสถานะได้</p>
            <?php elseif ($awaitsPayment): ?>
                <p class="mt-4 rounded-standard bg-amber-50 px-4 py-3 text-small text-amber-900">ออเดอร์นี้ยังรอการชำระเงินผ่านพร้อมเพย์</p>
                <form action="/admin/orders/<?= e($order['reference']) ?>" method="post" class="mt-4">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="mark_paid">
                    <button type="submit" class="btn btn-primary w-full font-bold">ยืนยันรับชำระเงินแล้ว</button>
                </form>
            <?php else: ?>
                <?php if ($step !== null && $step < $lastStep): ?>
                    <form action="/admin/orders/<?= e($order['reference']) ?>" method="post" class="mt-4">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="step">
                        <input type="hidden" name="step" value="<?= $step + 1 ?>">
                        <button type="submit" class="btn btn-primary w-full font-bold">เลื่อนเป็น “<?= e(OrderRepository::STATUSES[$step + 1]) ?>”</button>
                    </form>
                <?php else: ?>
                    <p class="mt-4 flex items-center gap-2 rounded-standard bg-status-success/10 px-4 py-3 text-small font-semibold text-status-success">
                        <?= icon('circle-check', 'size-4') ?>จัดส่งสำเร็จครบทุกขั้นตอนแล้ว
                    </p>
                <?php endif ?>

                <div class="mt-5 border-t border-border-default pt-5">
                    <p class="text-small font-semibold text-text-secondary-strong">กำหนดขั้นสถานะโดยตรง</p>
                    <ol class="mt-3 space-y-2">
                        <?php foreach (OrderRepository::STATUSES as $index => $label):
                            $isCurrent = $step === $index;
                            $isPassed = $step !== null && $index < $step;
                        ?>
                            <li>
                                <form action="/admin/orders/<?= e($order['reference']) ?>" method="post">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="step">
                                    <input type="hidden" name="step" value="<?= $index ?>">
                                    <button type="submit" <?= $isCurrent ? 'disabled' : '' ?> class="flex w-full items-center justify-between gap-3 rounded-standard border px-3.5 py-2.5 text-left text-small transition-colors <?= $isCurrent ? 'border-brand-primary bg-brand-primary-soft font-bold text-brand-primary' : 'border-border-default hover:border-border-control hover:bg-bg-subtle' ?>">
                                        <span class="flex items-center gap-2.5">
                                            <span class="flex size-5 shrink-0 items-center justify-center rounded-full text-xs font-bold <?= $isCurrent ? 'bg-brand-primary text-text-on-brand' : ($isPassed ? 'bg-status-success text-text-on-brand' : 'bg-bg-subtle text-text-secondary-strong') ?>">
                                                <?= $isPassed ? icon('check', 'size-3') : ($index + 1) ?>
                                            </span>
                                            <span><?= e($label) ?></span>
                                        </span>
                                        <?php if ($isCurrent): ?><span class="text-xs">ปัจจุบัน</span><?php endif ?>
                                    </button>
                                </form>
                            </li>
                        <?php endforeach ?>
                    </ol>
                </div>
            <?php endif ?>

            <?php if ($state !== 'delivered' && $state !== 'cancelled'): ?>
                <details class="mt-6 border-t border-border-default pt-5">
                    <summary class="link inline-flex min-h-11 cursor-pointer items-center text-small text-status-error">ยกเลิกออเดอร์นี้</summary>
                    <p class="mt-2 text-small text-text-secondary-strong">เมื่อยกเลิกแล้วจะไม่สามารถเปลี่ยนกลับได้</p>
                    <form action="/admin/orders/<?= e($order['reference']) ?>" method="post" class="mt-3">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="cancel">
                        <button type="submit" class="btn btn-outline w-full border-status-error text-status-error hover:bg-status-error hover:text-text-on-brand">ยืนยันยกเลิกออเดอร์</button>
                    </form>
                </details>
            <?php endif ?>
        </aside>
    </div>
<?php endif ?>
