<?php /** @var array $item @var string $sizes */ ?>
<li class="group min-w-0">
    <?php view('partials/food-photo', ['item' => $item, 'sizes' => $sizes]) ?>
    <h3 class="mt-4 leading-6.5 font-semibold"><?= e($item['name_th']) ?></h3>
    <div class="flex min-h-7 items-center justify-between gap-3">
        <p class="text-text-secondary-strong"><?= e(baht($item['price'])) ?></p>
        <?php if ($item['is_available']): ?><div class="-my-2"><?php view('partials/add-button', ['item' => $item]) ?></div><?php endif ?>
    </div>
</li>
