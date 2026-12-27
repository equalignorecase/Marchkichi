<?php
/** @var array $item @var string $sizes @var string $level Heading level of the name. @var bool $plain Without frame and photo background. @var bool $reveal */
$level ??= 'h3';
$plain ??= false;
$reveal ??= false;
?>
<li data-key="<?= e($item['id']) ?>" <?= $reveal ? 'data-reveal' : '' ?> class="group relative flex min-w-0 flex-col <?= $plain ? '' : 'rounded-card border border-border-default p-2 transition-colors hover:border-border-control md:p-3' ?>">
    <?php view('partials/menu/food-photo', ['item' => $item, 'sizes' => $sizes, 'plain' => $plain]) ?>
    <div class="flex grow flex-col justify-between pt-3 <?= $plain ? '' : 'px-1 pb-1' ?>">
        <<?= $level ?> class="leading-6.5 <?= $plain ? 'underline-offset-4 group-hover:underline' : '' ?>"><a href="/menu/<?= e($item['slug']) ?>" class="after:absolute after:inset-0 after:rounded-card"><?= e($item['name_th']) ?></a></<?= $level ?>>
        <div class="mt-1 flex min-h-11 items-center justify-between gap-3">
            <p class="font-bold"><?= e(baht($item['price'])) ?></p>
            <?php if ($item['is_available']) view('partials/menu/add-button', ['item' => $item]) ?>
        </div>
    </div>
</li>
