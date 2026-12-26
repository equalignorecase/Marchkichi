<?php
/** Account control for wide screens. Small screens use mobile-menu. */
/** @var array{id: int, name: string}|null $user @var string $loginUrl */
if ($user === null): ?>
    <a href="<?= e($loginUrl) ?>" class="nav-link whitespace-nowrap max-md:hidden"><span class="hidden xl:contents"><?= icon('user') ?></span>เข้าสู่ระบบ</a>
<?php else: ?>
    <details data-menu class="relative hidden md:block">
        <summary aria-label="บัญชีของ <?= e($user['name']) ?>" class="nav-link w-11 cursor-pointer list-none px-0 [&::-webkit-details-marker]:hidden"><?= icon('user') ?></summary>
        <div class="absolute top-full right-0 mt-4 w-60 rounded-card border border-border-default bg-bg-surface py-2 shadow-overlay">
            <?php view('partials/account/account-links', ['user' => $user, 'row' => 'px-4']) ?>
        </div>
    </details>
<?php endif ?>
