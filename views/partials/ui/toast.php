<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$styles = [
    'ok' => ['circle-check', 'border-l-emerald-400', 'text-emerald-400'],
    'error' => ['circle-alert', 'border-l-red-400', 'text-red-400'],
    'info' => ['info', 'border-l-sky-400', 'text-sky-400'],
];
$flashType = $flash !== null
    ? ($flash['type'] ?? (($flash['ok'] ?? true) ? 'ok' : 'error'))
    : null;
if ($flashType !== null && !isset($styles[$flashType])) {
    $flashType = 'info';
}
$flashAction = is_array($flash['action'] ?? null) ? $flash['action'] : null;
?>
<div data-toast role="status" aria-live="polite" class="pointer-events-none fixed inset-x-4 bottom-6 z-40 flex justify-center md:bottom-8">
    <?php if ($flash !== null && $flashType !== null): [$iconName, $borderClass, $iconClass] = $styles[$flashType] ?>
        <div data-toast-item class="toast-item pointer-events-auto flex w-full max-w-115 items-center gap-3.5 rounded-standard border-l-4 <?= $borderClass ?> bg-bg-inverse py-3.5 pr-2.5 pl-4 text-small text-text-on-brand shadow-overlay">
            <span class="shrink-0 <?= $iconClass ?>"><?= icon($iconName) ?></span>
            <span data-toast-message class="min-w-0 flex-1"><?= e((string) ($flash['message'] ?? '')) ?></span>
            <?php if ($flashAction !== null && isset($flashAction['url'], $flashAction['label'])): ?>
                <a data-toast-action href="<?= e((string) $flashAction['url']) ?>" class="shrink-0 font-semibold text-text-on-brand underline underline-offset-4 hover:opacity-80"><?= e((string) $flashAction['label']) ?></a>
            <?php endif ?>
            <button type="button" data-toast-close aria-label="ปิดการแจ้งเตือน" class="flex size-8 shrink-0 items-center justify-center rounded-standard text-text-on-brand/70 transition-colors hover:bg-bg-surface/10 hover:text-text-on-brand"><?= icon('x', 'size-4') ?></button>
        </div>
    <?php endif ?>
</div>
<?php foreach ($styles as $type => [$iconName, $borderClass, $iconClass]): ?>
    <template data-toast-template="<?= e($type) ?>">
        <div data-toast-item class="toast-item pointer-events-auto flex w-full max-w-115 items-center gap-3.5 rounded-standard border-l-4 <?= $borderClass ?> bg-bg-inverse py-3.5 pr-2.5 pl-4 text-small text-text-on-brand shadow-overlay">
            <span class="shrink-0 <?= $iconClass ?>"><?= icon($iconName) ?></span>
            <span data-toast-message class="min-w-0 flex-1"></span>
            <a data-toast-action hidden href="#" class="shrink-0 font-semibold text-text-on-brand underline underline-offset-4 hover:opacity-80 [&[hidden]]:hidden"></a>
            <button type="button" data-toast-close aria-label="ปิดการแจ้งเตือน" class="flex size-8 shrink-0 items-center justify-center rounded-standard text-text-on-brand/70 transition-colors hover:bg-bg-surface/10 hover:text-text-on-brand"><?= icon('x', 'size-4') ?></button>
        </div>
    </template>
<?php endforeach ?>
