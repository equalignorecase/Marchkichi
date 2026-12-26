<?php
/** @var array{id: int, name: string}|null $user */
$path = $_SERVER['REQUEST_URI'] ?? '/';
if ($user === null): ?>
    <a href="/login<?= $path === '/' ? '' : '?' . e(http_build_query(['return_to' => $path])) ?>" class="btn btn-text link pl-2">เข้าสู่ระบบ</a>
<?php else: ?>
    <details data-menu class="relative">
        <summary aria-label="บัญชีของ <?= e($user['name']) ?>" class="flex size-12 cursor-pointer list-none items-center justify-center rounded-standard transition-colors hover:bg-bg-subtle [&::-webkit-details-marker]:hidden"><?= icon('user', 'size-6') ?></summary>
        <div class="absolute top-full right-0 z-10 mt-2 w-60 rounded-standard border border-border-default bg-bg-surface py-2 shadow-overlay">
            <p class="truncate border-b border-border-default px-4 pt-1 pb-3 font-semibold"><?= e($user['name']) ?></p>
            <ul class="pt-2">
                <?php foreach (['/account' => 'บัญชีของฉัน', '/orders' => 'ประวัติการสั่งอาหาร', '/addresses' => 'ที่อยู่จัดส่ง'] as $url => $label): ?>
                    <li><a href="<?= e($url) ?>" class="flex h-11 items-center px-4 -outline-offset-2 hover:bg-bg-subtle"><?= e($label) ?></a></li>
                <?php endforeach ?>
                <li>
                    <form action="/logout" method="post">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <button type="submit" class="flex h-11 w-full items-center px-4 -outline-offset-2 hover:bg-bg-subtle">ออกจากระบบ</button>
                    </form>
                </li>
            </ul>
        </div>
    </details>
<?php endif ?>
