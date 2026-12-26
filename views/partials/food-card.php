<?php /** @var array $item */ ?>
<li class="group min-w-0">
    <?php view('partials/food-photo', ['item' => $item]) ?>
    <div class="mt-4 flex items-start justify-between gap-3">
        <div class="min-w-0">
            <h3 class="leading-6.5 font-semibold"><?= e($item['name_th']) ?></h3>
            <p class="text-text-secondary-strong"><?= e(baht($item['price'])) ?></p>
        </div>
        <?php if ($item['is_available']) view('partials/add-button', ['item' => $item]) ?>
    </div>
</li>
