<?php /** @var array $item */ ?>
<li class="flex min-h-21 flex-1 items-center gap-6 border-b border-border-default">
    <h3 class="min-w-0 flex-1 text-h4 font-semibold"><?= e($item['name_th']) ?></h3>
    <p class="text-text-secondary-strong"><?= e(baht($item['price'])) ?></p>
    <?php if ($item['is_available']): view('partials/add-button', ['item' => $item]); else: ?><span class="text-text-secondary-strong">หมดแล้ว</span><?php endif ?>
</li>
