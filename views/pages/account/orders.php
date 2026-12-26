<?php /** @var list<array> $orders */ ?>
<section class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <div class="mx-auto max-w-content">
        <h1 class="text-h2">ประวัติการสั่งอาหาร</h1>
        <?php view('partials/account/account-tabs', ['current' => 'orders']) ?>
        <?php if (!$orders): ?>
            <div class="py-16">
                <?php view('partials/ui/state', ['level' => 'h2', 'icon' => 'receipt-text', 'heading' => 'ยังไม่มีประวัติการสั่งอาหาร', 'body' => 'เมื่อสั่งอาหารแล้ว ออเดอร์ของคุณจะอยู่ที่นี่', 'actionLabel' => 'ดูเมนูอาหาร', 'actionUrl' => '/menu']) ?>
            </div>
        <?php else: ?>
            <ul class="mt-6 space-y-3 md:space-y-4 lg:mt-8">
                <?php foreach ($orders as $order):
                    $dishes = implode(', ', array_map(static fn (array $line): string => $line['item']['name_th'] . ' × ' . $line['quantity'], $order['lines']));
                    $status = match ($order['state']) {
                        'delivered' => 'bg-bg-subtle text-status-success',
                        'cancelled' => 'bg-bg-subtle text-text-secondary-strong',
                        default => 'bg-brand-primary-soft text-brand-primary',
                    };
                ?>
                    <li class="group relative rounded-card border border-border-default p-4 transition-colors hover:border-border-control md:flex md:items-center md:gap-8 md:p-6">
                        <div class="flex min-w-0 flex-1 gap-4 md:gap-6">
                            <img src="<?= e(asset('images/dishes/' . $order['lines'][0]['item']['image'])) ?>" srcset="<?= e(srcset('dishes/' . $order['lines'][0]['item']['image'], 1000, DISH_WIDTHS)) ?>" sizes="80px" alt="" width="1000" height="1000" loading="lazy" class="size-16 shrink-0 rounded-small bg-bg-subtle object-cover md:size-20">
                            <div class="min-w-0">
                                <p class="inline-block rounded-full px-3 text-small font-bold <?= $status ?>"><?= e($order['status_label']) ?></p>
                                <h2 class="mt-1"><?= e($dishes) ?></h2>
                                <p class="text-small text-text-secondary-strong"><?= e(thai_datetime($order['placed'])) ?> · <span class="font-latin"><?= e($order['reference']) ?></span></p>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between gap-6 border-t border-border-default pt-3 md:mt-0 md:border-0 md:pt-0">
                            <div class="md:text-right">
                                <p class="text-h3 font-bold"><?= e(baht($order['total'])) ?></p>
                                <p class="text-small text-text-secondary-strong"><?= e($order['payment_label']) ?></p>
                            </div>
                            <a href="/orders/<?= e($order['reference']) ?>" class="inline-flex min-h-11 items-center gap-2 whitespace-nowrap underline-offset-4 group-hover:underline after:absolute after:inset-0 after:rounded-card">ดูรายละเอียด<span class="sr-only"> ออเดอร์ <?= e($order['reference']) ?></span></a>
                        </div>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
</section>
