<?php
/** @var string $current One of 'account', 'orders', 'addresses'. */
$tabs = [
    'account' => ['/account', 'user', 'บัญชีของฉัน'],
    'orders' => ['/orders', 'receipt-text', 'ประวัติการสั่งอาหาร'],
    'addresses' => ['/addresses', 'map-pin', 'ที่อยู่จัดส่ง'],
];
?>
<nav aria-label="เมนูบัญชี" class="mt-6 flex flex-wrap gap-2 border-b border-border-default pb-4">
    <?php foreach ($tabs as $key => [$url, $icon, $label]): ?>
        <a href="<?= e($url) ?>" <?= $current === $key ? 'aria-current="page"' : '' ?> class="nav-link <?= $current === $key ? '' : 'text-text-secondary-strong hover:text-text-primary' ?>">
            <?= icon($icon, 'size-4') ?><span><?= e($label) ?></span>
        </a>
    <?php endforeach ?>
</nav>
