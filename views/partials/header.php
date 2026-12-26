<?php
/** @var string $active */
$links = ['home' => ['/', 'หน้าแรก'], 'menu' => ['/menu', 'เมนูอาหาร'], 'track' => ['/track', 'ติดตามออเดอร์']];
$count = Cart::count();
$user = Auth::user();
$loginUrl = auth_url('/login', $_SERVER['REQUEST_URI'] ?? '/');
?>
<header data-header class="relative z-10 border-b border-transparent bg-bg-page px-6 transition-colors data-scrolled:border-border-default md:sticky md:top-0 lg:px-20">
    <div class="mx-auto flex h-16 max-w-content items-center md:h-20">
        <div class="flex flex-1 items-center">
            <a href="/" aria-label="Marchkichi หน้าแรก" class="flex min-h-11 items-center"><?php view('partials/wordmark') ?></a>
        </div>
        <nav aria-label="เมนูหลัก" class="hidden gap-6 md:flex">
            <?php foreach ($links as $key => [$url, $label]): $on = $active === $key ?>
                <a href="<?= e($url) ?>" <?= $on ? 'aria-current="page"' : '' ?>
                   class="relative flex h-20 items-center px-3 transition-colors <?= $on ? 'text-brand-primary after:absolute after:inset-x-3 after:bottom-0 after:h-0.5 after:bg-brand-primary' : 'hover:text-text-secondary-strong' ?>"><?= e($label) ?></a>
            <?php endforeach ?>
        </nav>
        <div class="-mr-3 flex items-center justify-end md:mr-0 md:flex-1 md:gap-2">
            <a href="/menu#menu-search" aria-label="ค้นหาเมนูอาหาร" class="flex size-12 items-center justify-center rounded-standard transition-colors hover:bg-bg-subtle"><?= icon('search', 'size-6') ?></a>
            <a href="/cart" data-cart-link aria-label="ตะกร้า <?= $count ?> รายการ" class="relative flex size-12 items-center justify-center rounded-standard transition-colors hover:bg-bg-subtle">
                <?= icon('shopping-bag', 'size-6') ?>
                <span data-cart-count <?= $count === 0 ? 'hidden' : '' ?> class="absolute top-1 left-6.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-bg-inverse px-1 font-latin text-small leading-none font-medium text-text-on-brand [&[hidden]]:hidden"><?= $count ?></span>
            </a>
            <?php view('partials/account-menu', ['user' => $user, 'loginUrl' => $loginUrl]) ?>
            <?php view('partials/mobile-menu', ['links' => $links, 'active' => $active, 'user' => $user, 'loginUrl' => $loginUrl]) ?>
        </div>
    </div>
</header>
