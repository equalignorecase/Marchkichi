<?php /** @var array $order */ $estimate = $order['step_times'][count(OrderRepository::STATUSES) - 1] ?>
<section class="px-6 pt-10 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <div class="mx-auto max-w-content">
        <div class="flex flex-col items-center rounded-card bg-bg-subtle px-6 py-10 text-center md:py-14">
            <span class="text-status-success"><?= icon('circle-check', 'size-12') ?></span>
            <h1 class="mt-4 text-h2">ได้รับคำสั่งซื้อของคุณแล้ว</h1>
            <p class="mt-1 text-text-secondary-strong">Marchkichi กำลังเตรียมความอร่อยเพื่อส่งถึงคุณ</p>
            <dl class="mt-6 flex flex-wrap justify-center gap-x-12 gap-y-4">
                <div><dt class="text-small text-text-secondary-strong">หมายเลขออเดอร์</dt><dd class="font-latin text-h3 font-bold"><?= e($order['reference']) ?></dd></div>
                <div><dt class="text-small text-text-secondary-strong">ถึงประมาณ (เวลาจำลอง)</dt><dd class="text-h3 font-bold"><?= e(thai_time($estimate)) ?></dd></div>
            </dl>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="/orders/<?= e($order['reference']) ?>" class="btn btn-primary font-bold">ติดตามออเดอร์</a>
                <a href="/" class="btn btn-outline">กลับหน้าแรก</a>
            </div>
        </div>
        <div class="mt-12 lg:mt-16"><?php view('partials/order/order-details', ['order' => $order]) ?></div>
    </div>
</section>
