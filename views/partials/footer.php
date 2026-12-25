<?php
$columns = [
    'สั่งอาหาร' => ['/menu' => 'เมนูอาหาร', '/track' => 'ติดตามออเดอร์', '/orders' => 'ประวัติการสั่งอาหาร'],
    'ช่องทางติดต่อ' => ['[เบอร์โทรศัพท์ร้าน]', '[อีเมลร้าน]', '[ที่อยู่ร้าน]'], // Placeholders until the restaurant supplies them.
    'ข้อมูล' => ['/privacy' => 'นโยบายความเป็นส่วนตัว', '/terms' => 'เงื่อนไขการใช้งาน'],
];
?>
<footer class="bg-bg-subtle px-6 py-16 lg:px-20">
    <div class="mx-auto max-w-content">
        <div class="flex flex-wrap gap-x-6 gap-y-12">
            <div class="w-full lg:w-auto lg:flex-1">
                <?php view('partials/wordmark', ['size' => 'text-[2.75rem]']) ?>
                <p class="mt-4 text-text-secondary-strong">รสชาติญี่ปุ่นที่คุณคิดถึง</p>
            </div>
            <?php foreach ($columns as $heading => $links): ?>
                <div class="w-52">
                    <h2 class="font-semibold"><?= e($heading) ?></h2>
                    <ul class="mt-4 space-y-4">
                        <?php foreach ($links as $url => $label): ?>
                            <li><?php if (is_string($url)): ?><a href="<?= e($url) ?>" class="transition-colors hover:text-brand-primary"><?= e($label) ?></a><?php else: ?><span class="text-text-secondary-strong"><?= e($label) ?></span><?php endif ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endforeach ?>
        </div>
        <p class="mt-12 border-t border-border-default pt-6 text-small text-text-secondary-strong">© <?= date('Y') ?> Marchkichi</p>
    </div>
</footer>
