<?php /** @var array $item @var string $sizes @var string $level Heading level of the name. */ $level ??= 'h3' ?>
<li data-key="<?= e($item['id']) ?>" class="group flex min-w-0 flex-col rounded-card border border-border-default p-2 transition-colors hover:border-border-control md:p-3">
    <?php view('partials/food-photo', ['item' => $item, 'sizes' => $sizes]) ?>
    <div class="flex grow flex-col justify-between px-1 pt-3 pb-1">
        <<?= $level ?> class="leading-6.5"><?= e($item['name_th']) ?></<?= $level ?>>
        <div class="mt-1 flex min-h-11 items-center justify-between gap-3">
            <p class="font-bold"><?= e(baht($item['price'])) ?></p>
            <?php if ($item['is_available']) view('partials/add-button', ['item' => $item]) ?>
        </div>
    </div>
</li>
