<?php /** @var array $links @var string $active @var array{id: int, name: string}|null $user @var string $loginUrl */ ?>
<details data-menu class="group md:hidden">
    <summary aria-label="เมนู" class="nav-link w-11 cursor-pointer list-none px-0 [&::-webkit-details-marker]:hidden">
        <span class="contents group-open:hidden"><?= icon('menu', 'size-6') ?></span><span class="hidden group-open:contents"><?= icon('x', 'size-6') ?></span>
    </summary>
    <div class="absolute inset-x-3 top-full mt-2 overflow-hidden rounded-card border border-border-default bg-bg-page py-2 shadow-overlay">
        <nav aria-label="เมนูหลัก">
            <?php foreach ($links as $key => [$url, $label, $icon]): $on = $active === $key ?>
                <a href="<?= e($url) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="flex h-12 items-center gap-3 px-5 -outline-offset-2 hover:bg-bg-subtle <?= $on ? 'bg-brand-primary-soft font-bold text-brand-primary' : '' ?>"><?= icon($icon) ?><?= e($label) ?></a>
            <?php endforeach ?>
        </nav>
        <?php if ($user === null): ?>
            <a href="<?= e($loginUrl) ?>" class="flex h-12 items-center gap-3 px-5 -outline-offset-2 hover:bg-bg-subtle"><?= icon('user') ?>เข้าสู่ระบบ</a>
            <a href="/register" class="btn btn-primary mx-4 mt-2 mb-2 flex rounded-full"><?= icon('user-plus') ?>สมัครสมาชิก</a>
        <?php else: ?>
            <div class="mt-3"><?php view('partials/account/account-links', ['user' => $user, 'row' => 'px-5']) ?></div>
        <?php endif ?>
    </div>
</details>
