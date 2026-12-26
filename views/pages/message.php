<?php /** @var string $heading @var string $body */ ?>
<section class="py-24">
    <?php view('partials/ui/state', [
        'level' => 'h1',
        'icon' => $icon ?? 'utensils',
        'heading' => $heading,
        'body' => $body,
        'actionLabel' => $actionLabel ?? 'ดูเมนูอาหาร',
        'actionUrl' => $actionUrl ?? '/menu',
    ]) ?>
</section>
