<?php /** @var string $icon @var string $heading @var string $body @var string $actionLabel @var string $actionUrl @var string $level */ $level ??= 'h2' ?>
<div class="mx-auto flex max-w-110 flex-col items-center px-6 py-12 text-center">
    <span class="<?= $icon === 'circle-alert' ? 'text-status-error' : 'text-text-secondary-strong' ?>"><?= icon($icon, 'size-6') ?></span>
    <<?= $level ?> class="mt-6 text-h3 font-semibold"><?= e($heading) ?></<?= $level ?>>
    <p class="mt-2 text-text-secondary-strong"><?= e($body) ?></p>
    <a href="<?= e($actionUrl) ?>" class="btn btn-outline mt-6"><?= e($actionLabel) ?></a>
</div>
