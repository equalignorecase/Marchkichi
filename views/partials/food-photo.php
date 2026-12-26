<?php /** @var array $item @var string $sizes Displayed width, for the sizes attribute. */ ?>
<div class="relative aspect-square overflow-hidden rounded-small bg-bg-subtle">
    <img src="<?= e(asset('images/' . $item['image'])) ?>" srcset="<?= e(srcset($item['image'], 1000, DISH_WIDTHS)) ?>" sizes="<?= e($sizes) ?>" alt="<?= e($item['name_th']) ?>" width="1000" height="1000" loading="lazy" class="size-full object-cover transition-transform motion-safe:group-hover:scale-102">
    <?php if (!$item['is_available']): ?>
        <div class="absolute inset-0 flex items-center justify-center bg-bg-page/70"><span class="rounded-small bg-bg-surface px-4 py-2">หมดแล้ว</span></div>
    <?php endif ?>
</div>
