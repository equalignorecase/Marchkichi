<?php
// Add 'ช่องทางติดต่อ' here when the restaurant supplies its phone, email and address.
$links = [
    '/menu' => 'เมนูอาหาร',
    '/track' => 'ติดตามออเดอร์',
    '/orders' => 'ประวัติการสั่งอาหาร',
    '/privacy' => 'นโยบายความเป็นส่วนตัว',
    '/terms' => 'เงื่อนไขการใช้งาน',
];
?>
<footer class="bg-bg-subtle px-6 py-10 lg:px-20">
    <div class="mx-auto max-w-content">
        <div class="lg:flex lg:items-center lg:justify-between lg:gap-10">
            <?php view('partials/wordmark') ?>
            <ul class="mt-4 grid grid-cols-2 gap-x-6 md:flex md:flex-wrap md:gap-x-8 lg:mt-0">
                <?php foreach ($links as $url => $label): ?>
                    <li><a href="<?= e($url) ?>" class="link inline-flex min-h-11 items-center"><?= e($label) ?></a></li>
                <?php endforeach ?>
            </ul>
        </div>
        <p class="mt-6 flex flex-wrap justify-between gap-x-6 text-small text-text-secondary-strong"><span>รสชาติญี่ปุ่นที่คุณคิดถึง</span><span>© <?= date('Y') ?> Marchkichi</span></p>
    </div>
</footer>
