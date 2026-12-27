<?php
/** One-button form for an order. */
/** @var array $order @var string $action @var string $label @var string $class @var ?array{title: string, body: string, ok: string} $confirm */
$confirm ??= null;
?>
<form action="/orders/<?= e($order['reference']) ?>/<?= e($action) ?>" method="post"<?php if ($confirm !== null): ?> data-confirm-title="<?= e($confirm['title']) ?>" data-confirm-body="<?= e($confirm['body']) ?>" data-confirm-ok="<?= e($confirm['ok']) ?>"<?php endif ?>>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <button type="submit" class="btn w-full <?= e($class) ?>"><?= e($label) ?></button>
</form>
