<?php /** @var array $item */ $available = (bool) $item['is_available'] ?>
<li class="flex min-w-0 flex-col">
    <div class="relative aspect-4/3 overflow-hidden rounded-small bg-bg-subtle">
        <img src="<?= e(asset('images/' . $item['image'])) ?>" alt="<?= e($item['name_th']) ?>" width="960" height="720" loading="lazy" class="size-full object-cover">
        <?php if (!$available): ?>
            <div class="absolute inset-0 flex items-center justify-center bg-bg-page/70"><span class="rounded-small bg-bg-surface px-4 py-2 font-semibold">หมดแล้ว</span></div>
        <?php endif ?>
    </div>
    <h3 class="mt-4 leading-6.5 font-semibold"><?= e($item['name_th']) ?></h3>
    <p lang="en" class="mt-1 font-latin text-caption leading-4 font-medium text-text-secondary-strong"><?= e($item['name_en']) ?></p>
    <p class="mt-1 line-clamp-2 min-h-12 text-small text-text-secondary-strong"><?= e($item['description_th']) ?></p>
    <div class="mt-auto flex items-center justify-between pt-4">
        <p class="font-semibold <?= $available ? '' : 'text-text-secondary-strong' ?>"><?= e(baht($item['price'])) ?></p>
        <?php view('partials/add-button', ['item' => $item]) ?>
    </div>
</li>
