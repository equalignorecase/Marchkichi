<?php /** @var array $item @var string $sizes Displayed width, for the sizes attribute. @var bool $plain Without background. */ $plain ??= false ?>
<div class="relative aspect-square overflow-hidden rounded-small <?= $plain ? '' : 'bg-bg-subtle' ?>">
    <img src="<?= e(asset('images/dishes/' . $item['image'])) ?>" srcset="<?= e(srcset('dishes/' . $item['image'], 1000, DISH_WIDTHS)) ?>" sizes="<?= e($sizes) ?>" alt="<?= e($item['name_th']) ?>" width="1000" height="1000" loading="lazy" class="size-full object-cover <?= $item['is_available'] ? 'transition-transform motion-safe:group-hover:scale-102' : 'opacity-40' ?>">
    <?php if (!$item['is_available']): ?>
        <div class="absolute inset-0 flex items-center justify-center"><span class="rounded-small bg-bg-surface px-4 py-2">หมดแล้ว</span></div>
    <?php endif ?>
</div>
