<?php
/** @var string $title @var string $active @var string $content @var bool $bare Page without header and footer. */
$bare ??= false;
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="สั่งอาหารญี่ปุ่นจาก Marchkichi ส่งตรงถึงหน้าบ้านคุณ">
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
    <link rel="preload" href="/assets/fonts/line-seed-sans-th-thai-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/line-seed-sans-th-thai-700.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</head>
<body class="flex min-h-dvh flex-col bg-bg-page font-sans text-body text-text-primary antialiased">
    <a href="#main" class="absolute top-0 left-0 z-20 -translate-y-full bg-bg-surface px-4 py-2 focus:translate-y-0">ข้ามไปยังเนื้อหา</a>
    <?php if (!$bare) view('partials/header', ['active' => $active]) ?>
    <main id="main" class="flex-1"><?= $content ?></main>
    <?php if (!$bare) view('partials/footer') ?>

    <div data-toast role="status" aria-live="polite" class="pointer-events-none fixed inset-x-4 bottom-8 z-10 flex justify-center">
        <?php if ($flash): ?>
            <div class="flex w-full max-w-110 items-center gap-4 rounded-standard bg-bg-inverse px-6 py-4 text-small text-text-on-brand shadow-overlay">
                <?= icon($flash['ok'] ? 'circle-check' : 'circle-alert') ?><span><?= e($flash['message']) ?></span>
            </div>
        <?php endif ?>
    </div>
    <template data-toast-template="ok"><div class="flex w-full max-w-110 items-center gap-4 rounded-standard bg-bg-inverse px-6 py-4 text-small text-text-on-brand shadow-overlay"><?= icon('circle-check') ?><span></span></div></template>
    <template data-toast-template="error"><div class="flex w-full max-w-110 items-center gap-4 rounded-standard bg-bg-inverse px-6 py-4 text-small text-text-on-brand shadow-overlay"><?= icon('circle-alert') ?><span></span></div></template>
</body>
</html>
