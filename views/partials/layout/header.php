<?php
/** One white pill that floats over the page: logo, pages, then search, cart and account. */
/** @var string $active */
$links = [
    'home' => ['/', 'หน้าแรก', 'house'],
    'menu' => ['/menu', 'เมนูอาหาร', 'utensils'],
    'promotions' => ['/#promotions', 'โปรโมชั่น', 'badge-percent'],
    'about' => ['/#about', 'เกี่ยวกับเรา', 'store'],
    'track' => ['/track', 'ติดตามออเดอร์', 'truck'],
];
$count = Cart::count();
$user = Auth::user();
$loginUrl = auth_url('/login', $_SERVER['REQUEST_URI'] ?? '/');
?>
<header class="pointer-events-none sticky top-0 z-20 h-(--header-height) px-3 pt-3 md:px-6 md:pt-4">
    <div class="pointer-events-auto mx-auto flex h-full max-w-content items-center justify-between rounded-full bg-bg-surface pr-1.5 pl-2 shadow-overlay md:pr-3 md:pl-3">
        <a href="/" aria-label="Marchkichi หน้าแรก" class="flex size-11 items-center justify-center rounded-full"><?php view('partials/layout/wordmark') ?></a>
        <nav aria-label="เมนูหลัก" class="hidden gap-1 whitespace-nowrap md:flex">
            <?php foreach ($links as $key => [$url, $label, $icon]): $on = $active === $key ?>
                <a href="<?= e($url) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="nav-link <?= ['promotions' => 'max-lg:hidden', 'about' => 'max-xl:hidden'][$key] ?? '' ?>"><span class="hidden xl:contents"><?= icon($icon) ?></span><?= e($label) ?></a>
            <?php endforeach ?>
        </nav>
        <div class="flex items-center md:gap-1">
            <a href="/menu#menu-search" aria-label="ค้นหาเมนูอาหาร" class="nav-link w-11 px-0"><?= icon('search') ?></a>
            <a href="/cart" data-cart-link aria-label="ตะกร้า <?= $count ?> รายการ" class="nav-link relative w-11 px-0">
                <?= icon('shopping-bag') ?>
                <span data-cart-count <?= $count === 0 ? 'hidden' : '' ?> class="absolute top-0.5 left-6 flex h-5 min-w-5 items-center justify-center rounded-full bg-bg-inverse px-1 font-latin text-small leading-none font-medium text-text-on-brand [&[hidden]]:hidden"><?= $count ?></span>
            </a>
            <?php view('partials/account/account-menu', ['user' => $user, 'loginUrl' => $loginUrl]) ?>
            <?php if ($user === null): ?><a href="/register" class="btn btn-primary hidden h-11 rounded-full px-5 lg:inline-flex"><span class="hidden xl:contents"><?= icon('user-plus') ?></span>สมัครสมาชิก</a><?php endif ?>
            <?php view('partials/layout/mobile-menu', ['links' => $links, 'active' => $active, 'user' => $user, 'loginUrl' => $loginUrl]) ?>
        </div>
    </div>
</header>
