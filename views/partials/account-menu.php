<?php
/** Account control for wide screens. Small screens use mobile-menu. */
/** @var array{id: int, name: string}|null $user @var string $loginUrl */
if ($user === null): ?>
    <a href="<?= e($loginUrl) ?>" class="btn btn-text link hidden pl-2 md:inline-flex">เข้าสู่ระบบ</a>
<?php else: ?>
    <details data-menu class="relative hidden md:block">
        <summary aria-label="บัญชีของ <?= e($user['name']) ?>" class="flex size-12 cursor-pointer list-none items-center justify-center rounded-standard transition-colors hover:bg-bg-subtle [&::-webkit-details-marker]:hidden"><?= icon('user', 'size-6') ?></summary>
        <div class="absolute top-full right-0 z-10 mt-2 w-60 rounded-standard border border-border-default bg-bg-surface py-2 shadow-overlay">
            <?php view('partials/account-links', ['user' => $user, 'row' => 'px-4']) ?>
        </div>
    </details>
<?php endif ?>
