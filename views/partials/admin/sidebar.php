<?php
/** @var string $active @var array{id: int, name: string, email: string} $admin */
$nav = [
    'dashboard' => ['/admin', 'house', 'ภาพรวมร้าน'],
    'orders' => ['/admin/orders', 'receipt-text', 'จัดการออเดอร์'],
    'menu' => ['/admin/menu', 'utensils', 'จัดการเมนูอาหาร'],
    'toppings' => ['/admin/toppings', 'plus', 'จัดการ Topping'],
    'users' => ['/admin/users', 'user', 'จัดการผู้ใช้'],
];
?>
<aside class="border-b border-border-default bg-bg-surface lg:sticky lg:top-0 lg:flex lg:h-dvh lg:flex-col lg:border-r lg:border-b-0">
    <div class="flex items-center justify-between gap-4 px-5 py-3.5 lg:border-b lg:border-border-default lg:px-6 lg:py-5">
        <a href="/admin" class="flex items-center gap-2.5">
            <?php view('partials/layout/wordmark', ['size' => 'size-9']) ?>
            <span class="rounded-full bg-brand-primary-soft px-2.5 py-0.5 text-small font-semibold text-brand-primary">Admin</span>
        </a>
        <a href="/" class="link text-small text-text-secondary-strong hover:text-text-primary lg:hidden">ดูหน้าร้าน</a>
    </div>

    <nav aria-label="เมนูหลังบ้าน" class="flex gap-1.5 overflow-x-auto px-4 pb-3 lg:flex-1 lg:flex-col lg:gap-1 lg:overflow-visible lg:px-4 lg:py-5">
        <?php foreach ($nav as $key => [$url, $icon, $label]): $on = $active === $key ?>
            <a href="<?= e($url) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="flex h-11 shrink-0 items-center gap-3 rounded-standard px-3.5 text-small transition-colors <?= $on ? 'bg-brand-primary-soft font-bold text-brand-primary' : 'text-text-secondary-strong hover:bg-bg-subtle hover:text-text-primary' ?>">
                <?= icon($icon, 'size-4') ?><span><?= e($label) ?></span>
            </a>
        <?php endforeach ?>
    </nav>

    <div class="hidden border-t border-border-default p-4 lg:block">
        <p class="truncate text-small font-semibold"><?= e($admin['name']) ?></p>
        <p class="truncate font-latin text-small text-text-secondary-strong"><?= e($admin['email']) ?></p>
        <div class="mt-4 flex flex-col gap-2">
            <a href="/" class="btn btn-outline h-10 w-full text-small"><?= icon('store', 'size-4') ?>ดูหน้าร้าน</a>
            <form action="/logout" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="flex h-10 w-full items-center justify-center rounded-standard text-small text-text-secondary-strong transition-colors hover:bg-bg-subtle hover:text-text-primary">ออกจากระบบ</button>
            </form>
        </div>
    </div>
</aside>
