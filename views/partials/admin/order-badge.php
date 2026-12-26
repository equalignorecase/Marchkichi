<?php
/** @var array<string, mixed> $order */
$classes = match ($order['state']) {
    'delivered' => 'bg-status-success/10 text-status-success',
    'active' => 'bg-brand-primary-soft text-brand-primary',
    'cancelled' => 'bg-bg-subtle text-text-secondary-strong',
    default => 'bg-amber-100 text-amber-800',
};
?>
<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-small font-semibold <?= $classes ?>"><?= e($order['status_label']) ?></span>
