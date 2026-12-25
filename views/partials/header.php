<?php
/** @var string $active */
$links = ['home' => ['/', 'หน้าแรก'], 'menu' => ['/menu', 'เมนูอาหาร'], 'track' => ['/track', 'ติดตามออเดอร์']];
$count = Cart::count();
?>
<header class="border-b border-border-default px-6 lg:px-20">
    <div class="mx-auto flex max-w-content flex-wrap items-center md:h-20 md:flex-nowrap">
        <div class="flex h-20 flex-1 items-center">
            <a href="/" aria-label="Marchkichi หน้าแรก"><?php view('partials/wordmark', ['size' => 'text-[1.625rem]']) ?></a>
        </div>
        <nav aria-label="เมนูหลัก" class="order-last flex w-full justify-center gap-6 md:order-none md:w-auto">
            <?php foreach ($links as $key => [$url, $label]): $on = $active === $key ?>
                <a href="<?= e($url) ?>" <?= $on ? 'aria-current="page"' : '' ?>
                   class="relative flex h-12 items-center px-3 transition-colors hover:text-brand-primary md:h-20 <?= $on ? 'font-semibold text-brand-primary after:absolute after:inset-x-3 after:bottom-0 after:h-0.5 after:bg-brand-primary' : '' ?>"><?= e($label) ?></a>
            <?php endforeach ?>
        </nav>
        <div class="flex flex-1 items-center justify-end gap-2">
            <a href="/menu#menu-search" aria-label="ค้นหาเมนูอาหาร" class="flex size-12 items-center justify-center rounded-standard transition-colors hover:bg-bg-subtle hover:text-brand-primary"><?= icon('search', 'size-6') ?></a>
            <a href="/cart" data-cart-link aria-label="ตะกร้า <?= $count ?> รายการ" class="relative flex size-12 items-center justify-center rounded-standard transition-colors hover:bg-bg-subtle hover:text-brand-primary">
                <?= icon('shopping-bag', 'size-6') ?>
                <span data-cart-count <?= $count === 0 ? 'hidden' : '' ?> class="absolute top-1 left-6.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-primary px-1 font-latin text-caption leading-none font-medium text-text-on-brand [&[hidden]]:hidden"><?= $count ?></span>
            </a>
            <a href="/login" class="btn btn-text pl-2">เข้าสู่ระบบ</a>
        </div>
    </div>
</header>
