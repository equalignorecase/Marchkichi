<?php /** @var array $links @var string $active @var array{id: int, name: string}|null $user @var string $loginUrl */ ?>
<details data-menu class="group md:hidden">
    <summary aria-label="เมนู" class="flex size-12 cursor-pointer list-none items-center justify-center rounded-standard transition-colors hover:bg-bg-subtle [&::-webkit-details-marker]:hidden">
        <span class="contents group-open:hidden"><?= icon('menu', 'size-6') ?></span><span class="hidden group-open:contents"><?= icon('x', 'size-6') ?></span>
    </summary>
    <div class="absolute inset-x-0 top-full border-b border-border-default bg-bg-page pt-2 pb-4 shadow-overlay">
        <nav aria-label="เมนูหลัก">
            <?php foreach ($links as $key => [$url, $label]): $on = $active === $key ?>
                <a href="<?= e($url) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="flex h-12 items-center px-6 -outline-offset-2 hover:bg-bg-subtle <?= $on ? 'underline decoration-brand-primary decoration-2 underline-offset-8' : '' ?>"><?= e($label) ?></a>
            <?php endforeach ?>
        </nav>
        <?php if ($user === null): ?>
            <a href="<?= e($loginUrl) ?>" class="flex h-12 items-center px-6 -outline-offset-2 hover:bg-bg-subtle">เข้าสู่ระบบ</a>
        <?php else: ?>
            <div class="mt-3"><?php view('partials/account-links', ['user' => $user, 'row' => 'px-6']) ?></div>
        <?php endif ?>
    </div>
</details>
