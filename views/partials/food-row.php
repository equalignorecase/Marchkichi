<?php /** @var array $item */ ?>
<li class="flex items-center gap-6 border-b border-border-default py-4">
    <img src="<?= e(asset('images/' . $item['image'])) ?>" alt="<?= e($item['name_th']) ?>" width="960" height="720" loading="lazy" class="h-22.5 w-30 rounded-small object-cover <?= $item['is_available'] ? '' : 'opacity-40' ?>">
    <div class="min-w-0 flex-1">
        <h3 class="leading-6.5 font-semibold"><?= e($item['name_th']) ?></h3>
        <p lang="en" class="mt-1 font-latin text-caption leading-4 font-medium text-text-secondary-strong"><?= e($item['name_en']) ?></p>
        <p class="mt-1 leading-6.5 font-semibold"><?= e(baht($item['price'])) ?></p>
    </div>
    <?php view('partials/add-button', ['item' => $item]) ?>
</li>
