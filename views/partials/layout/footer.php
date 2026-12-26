<?php
$shop = restaurant();
$links = [
    '/menu' => 'เมนูอาหาร',
    '/#about' => 'เกี่ยวกับเรา',
    '/track' => 'ติดตามออเดอร์',
    '/orders' => 'ประวัติการสั่งอาหาร',
    '/privacy' => 'นโยบายความเป็นส่วนตัว',
    '/terms' => 'เงื่อนไขการใช้งาน',
];
?>
<footer class="bg-bg-subtle px-6 py-10 lg:px-20">
    <div class="mx-auto max-w-content">
        <div class="lg:flex lg:items-center lg:justify-between lg:gap-10">
            <?php view('partials/layout/wordmark', ['size' => 'size-9']) ?>
            <ul class="mt-4 grid grid-cols-2 gap-x-6 md:flex md:flex-wrap md:gap-x-8 lg:mt-0">
                <?php foreach ($links as $url => $label): ?>
                    <li><a href="<?= e($url) ?>" class="link inline-flex min-h-11 items-center"><?= e($label) ?></a></li>
                <?php endforeach ?>
            </ul>
        </div>
        <address class="mt-6 flex flex-col gap-x-6 text-small text-text-secondary-strong not-italic md:flex-row md:flex-wrap">
            <span class="text-text-primary">ช่องทางติดต่อ<?= $shop['is_sample'] ? ' (ข้อมูลตัวอย่าง)' : '' ?></span>
            <?php if ($shop['is_sample']): // Sample details must not start a real call or email. ?>
                <span><?= e($shop['phone']) ?></span><span><?= e($shop['email']) ?></span>
            <?php else: ?>
                <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $shop['phone'])) ?>" class="link"><?= e($shop['phone']) ?></a><a href="mailto:<?= e($shop['email']) ?>" class="link"><?= e($shop['email']) ?></a>
            <?php endif ?>
            <span><?= e($shop['address']) ?></span>
        </address>
        <p class="mt-4 flex flex-wrap justify-between gap-x-6 text-small text-text-secondary-strong"><span>รสชาติญี่ปุ่นที่คุณคิดถึง</span><span>© <?= date('Y') ?> Marchkichi</span></p>
    </div>
</footer>
