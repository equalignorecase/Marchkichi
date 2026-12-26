<?php
/** Dishes, address and payment of a saved order. */
/** @var array $order */
$address = array_filter([
    trim($order['house_no'] . ' ' . $order['building']),
    $order['street'],
    trim($order['subdistrict'] . ' ' . $order['district']),
    $order['province'] . ' ' . $order['postcode'],
]);
?>
<div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_22rem] lg:gap-20">
    <section aria-labelledby="items-heading">
        <h2 id="items-heading" class="text-h3 font-bold">รายการอาหาร</h2>
        <div class="mt-4"><?php view('partials/order/order-items', ['lines' => $order['lines']]) ?></div>
        <div class="mt-6 border-t border-border-default pt-6"><?php view('partials/order/order-totals', ['subtotal' => (float) $order['subtotal'], 'deliveryFee' => (float) $order['delivery_fee'], 'total' => $order['total']]) ?></div>
    </section>
    <div class="space-y-8">
        <section aria-labelledby="address-heading">
            <h2 id="address-heading" class="text-h3 font-bold">ที่อยู่จัดส่ง</h2>
            <p class="mt-2 wrap-anywhere"><?= e($order['recipient']) ?><br><?= e($order['phone']) ?></p>
            <p class="mt-2 wrap-anywhere text-text-secondary-strong"><?= implode('<br>', array_map(e(...), $address)) ?></p>
            <?php if ($order['delivery_note'] !== ''): ?><p class="mt-2 wrap-anywhere text-text-secondary-strong">หมายเหตุ: <?= e($order['delivery_note']) ?></p><?php endif ?>
        </section>
        <section aria-labelledby="payment-heading">
            <h2 id="payment-heading" class="text-h3 font-bold">การชำระเงิน</h2>
            <p class="mt-2"><?= e(OrderRepository::PAYMENT_METHODS[$order['payment_method']]) ?></p>
            <p class="text-text-secondary-strong"><?= e($order['payment_label']) ?></p>
        </section>
    </div>
</div>
