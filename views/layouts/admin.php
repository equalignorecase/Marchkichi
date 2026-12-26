<?php
/** @var string $title @var string $active @var string $content @var array{id: int, name: string, email: string} $admin */
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" href="/assets/images/brand/favicon.svg" type="image/svg+xml">
    <link rel="preload" href="/assets/fonts/line-seed-sans-th-thai-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/line-seed-sans-th-thai-700.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</head>
<body class="min-h-dvh bg-bg-subtle font-sans text-body text-text-primary antialiased">
    <a href="#main" class="absolute top-0 left-0 z-30 -translate-y-full bg-bg-surface px-4 py-2 focus:translate-y-0">ข้ามไปยังเนื้อหา</a>

    <div class="min-h-dvh lg:grid lg:grid-cols-[16rem_minmax(0,1fr)]">
        <?php view('partials/admin/sidebar', ['active' => $active, 'admin' => $admin]) ?>
        <main id="main" class="min-w-0 px-5 py-6 md:px-8 lg:px-10 lg:py-8">
            <div class="mx-auto max-w-6xl">
                <?= $content ?>
            </div>
        </main>
    </div>

    <?php view('partials/ui/toast') ?>
</body>
</html>
