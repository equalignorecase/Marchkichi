<?php /** One-button form for an order. */ /** @var array $order @var string $action @var string $label @var string $class */ ?>
<form action="/orders/<?= e($order['reference']) ?>/<?= e($action) ?>" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <button type="submit" class="btn w-full <?= e($class) ?>"><?= e($label) ?></button>
</form>
