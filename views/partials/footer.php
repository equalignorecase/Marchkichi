<?php
$columns = [
    'สั่งอาหาร' => ['/menu' => 'เมนูอาหาร', '/track' => 'ติดตามออเดอร์', '/orders' => 'ประวัติการสั่งอาหาร'],
    // Add 'ช่องทางติดต่อ' here when the restaurant supplies its phone, email and address.
    'ข้อมูล' => ['/privacy' => 'นโยบายความเป็นส่วนตัว', '/terms' => 'เงื่อนไขการใช้งาน'],
];
?>
<footer class="bg-bg-subtle px-6 py-12 lg:px-20">
    <div class="mx-auto max-w-content">
        <div class="flex flex-wrap gap-x-6 gap-y-8">
            <div class="w-full lg:w-auto lg:flex-1">
                <?php view('partials/wordmark') ?>
                <p class="mt-2 text-text-secondary-strong">รสชาติญี่ปุ่นที่คุณคิดถึง</p>
            </div>
            <?php foreach ($columns as $heading => $links): ?>
                <div class="w-[calc(50%-0.75rem)] md:w-52">
                    <h2 class="font-semibold"><?= e($heading) ?></h2>
                    <ul class="mt-2">
                        <?php foreach ($links as $url => $label): ?>
                            <li><a href="<?= e($url) ?>" class="link inline-flex min-h-11 items-center"><?= e($label) ?></a></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endforeach ?>
        </div>
        <p class="mt-8 border-t border-border-default pt-6 text-small text-text-secondary-strong">© <?= date('Y') ?> Marchkichi</p>
    </div>
</footer>
