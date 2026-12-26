<?php /** @var array{id: int, name: string} $user @var string $row Classes for each row. */ ?>
<p class="truncate border-b border-border-default pt-1 pb-3 font-semibold <?= e($row) ?>"><?= e($user['name']) ?></p>
<ul class="pt-2">
    <?php if (Auth::isAdmin()): ?>
        <li><a href="/admin" class="flex h-11 items-center font-semibold text-brand-primary -outline-offset-2 hover:bg-brand-primary-soft <?= e($row) ?>">จัดการร้าน (หลังบ้าน)</a></li>
    <?php endif ?>
    <?php foreach (['/account' => 'บัญชีของฉัน', '/orders' => 'ประวัติการสั่งอาหาร', '/addresses' => 'ที่อยู่จัดส่ง'] as $url => $label): ?>
        <li><a href="<?= e($url) ?>" class="flex h-11 items-center -outline-offset-2 hover:bg-bg-subtle <?= e($row) ?>"><?= e($label) ?></a></li>
    <?php endforeach ?>
    <li>
        <form action="/logout" method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <button type="submit" class="flex h-11 w-full items-center -outline-offset-2 hover:bg-bg-subtle <?= e($row) ?>">ออกจากระบบ</button>
        </form>
    </li>
</ul>
