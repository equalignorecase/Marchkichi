<?php
/** @var array{id: int, name: string, email: string} $admin @var list<array<string, mixed>> $users @var array<string, int> $counts @var string $roleFilter @var string $keyword */
$tabs = [
    'all' => 'ทั้งหมด',
    'admin' => 'ผู้ดูแลระบบ',
    'customer' => 'ลูกค้า',
];
$tabUrl = static function (string $role) use ($keyword): string {
    $params = array_filter(['role' => $role === 'all' ? null : $role, 'q' => $keyword !== '' ? $keyword : null]);

    return '/admin/users' . ($params ? '?' . http_build_query($params) : '');
};
?>
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-h2">จัดการผู้ใช้</h1>
        <p class="mt-1 text-small text-text-secondary-strong tabular-nums">แสดง <?= count($users) ?> บัญชี</p>
    </div>
    <a href="/admin/users/new" class="btn btn-primary h-11 px-5 text-small font-bold"><?= icon('user-plus', 'size-4') ?>เพิ่มผู้ใช้ใหม่</a>
</div>

<div class="mt-5 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <nav aria-label="กรองสิทธิ์ผู้ใช้" class="flex flex-wrap gap-2">
        <?php foreach ($tabs as $key => $label): $on = $roleFilter === $key ?>
            <a href="<?= e($tabUrl($key)) ?>" <?= $on ? 'aria-current="page"' : '' ?> class="inline-flex h-10 items-center gap-2 rounded-full border px-4 text-small transition-colors <?= $on ? 'border-brand-primary bg-brand-primary-soft font-bold text-brand-primary' : 'border-border-default bg-bg-surface text-text-secondary-strong hover:border-border-control hover:text-text-primary' ?>">
                <span><?= e($label) ?></span>
                <span class="tabular-nums opacity-80"><?= $counts[$key] ?></span>
            </a>
        <?php endforeach ?>
    </nav>

    <form action="/admin/users" method="get" role="search" class="relative w-full md:w-72">
        <?php if ($roleFilter !== 'all'): ?><input type="hidden" name="role" value="<?= e($roleFilter) ?>"><?php endif ?>
        <label for="admin-user-search" class="sr-only">ค้นหาผู้ใช้</label>
        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-text-secondary-strong"><?= icon('search', 'size-4') ?></span>
        <input id="admin-user-search" name="q" type="text" value="<?= e($keyword) ?>" placeholder="ค้นหาชื่อ, อีเมล, เบอร์โทร..." class="h-10 w-full rounded-standard border border-border-default bg-bg-surface pr-10 pl-10 text-small transition-colors placeholder:text-text-secondary-strong hover:border-border-control">
        <?php if ($keyword !== ''): ?>
            <a href="<?= e($tabUrl($roleFilter)) ?>" aria-label="ล้างคำค้นหา" class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-text-secondary-strong hover:text-text-primary"><?= icon('x', 'size-4') ?></a>
        <?php endif ?>
    </form>
</div>

<div class="mt-6 overflow-hidden rounded-card border border-border-default bg-bg-surface">
    <?php if (!$users): ?>
        <div class="p-10 text-center">
            <p class="font-semibold">ไม่พบบัญชีผู้ใช้ตามเงื่อนไขนี้</p>
            <?php if ($keyword !== '' || $roleFilter !== 'all'): ?>
                <p class="mt-3"><a href="/admin/users" class="btn btn-outline h-10 px-4 text-small">ดูผู้ใช้ทั้งหมด</a></p>
            <?php endif ?>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-small">
                <thead class="border-b border-border-default bg-bg-subtle/60 text-text-secondary-strong">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">ผู้ใช้</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold whitespace-nowrap">เบอร์โทร</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold whitespace-nowrap">สิทธิ์</th>
                        <th scope="col" class="px-4 py-3.5 text-right font-semibold whitespace-nowrap">ออเดอร์</th>
                        <th scope="col" class="px-4 py-3.5 font-semibold whitespace-nowrap">สมัครเมื่อ</th>
                      <th scope="col" class="px-5 py-3.5 text-right font-semibold whitespace-nowrap">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-default">
                    <?php foreach ($users as $row):
                        $isAdmin = $row['role'] === 'admin';
                        $isSelf = $row['id'] === $admin['id'];
                        $canDelete = !$isSelf && $row['order_count'] === 0 && !($isAdmin && $counts['admin'] <= 1);
                    ?>
                        <tr class="transition-colors hover:bg-bg-subtle/40">
                            <td class="px-5 py-4 align-middle">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-body font-bold"><?= e($row['name']) ?></span>
                                    <?php if ($isSelf): ?><span class="rounded-full bg-status-success/10 px-2 py-0.5 text-xs font-semibold text-status-success">คุณ</span><?php endif ?>
                                </div>
                                <p class="font-latin text-text-secondary-strong"><?= e($row['email']) ?></p>
                            </td>
                            <td class="px-4 py-4 align-middle whitespace-nowrap tabular-nums text-text-secondary-strong">
                                <?= $row['phone'] !== '' ? e($row['phone']) : '—' ?>
                            </td>
                            <td class="px-4 py-4 align-middle whitespace-nowrap">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 font-semibold <?= $isAdmin ? 'bg-brand-primary-soft text-brand-primary' : 'bg-bg-subtle text-text-secondary-strong' ?>"><?= e(UserRepository::ROLES[$row['role']] ?? $row['role']) ?></span>
                            </td>
                            <td class="px-4 py-4 text-right align-middle whitespace-nowrap tabular-nums">
                                <span class="font-semibold"><?= $row['order_count'] ?></span>
                            </td>
                            <td class="px-4 py-4 align-middle whitespace-nowrap text-text-secondary-strong">
                                <?= e(thai_datetime($row['created'])) ?>
                            </td>
                            <td class="px-5 py-4 text-right align-middle whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="/admin/users/<?= $row['id'] ?>/edit" class="btn btn-outline h-9 min-w-16 px-3.5 text-small">แก้ไข</a>
                                    <?php if ($canDelete): ?>
                                        <form action="/admin/users" method="post" data-confirm-title="ลบบัญชีผู้ใช้?" data-confirm-body="ลบบัญชี “<?= e($row['name']) ?>” (<?= e($row['email']) ?>) ถาวร ที่อยู่จัดส่งที่บันทึกไว้จะถูกลบด้วย" data-confirm-ok="ยืนยันลบบัญชี">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? '/admin/users') ?>">
                                            <button type="submit" class="btn h-9 min-w-14 border-status-error/30 bg-brand-primary-soft/60 px-3.5 text-small font-semibold text-status-error hover:border-status-error hover:bg-status-error hover:text-text-on-brand">ลบ</button>
                                        </form>
                                    <?php else: ?>
                                        <button type="button" disabled title="<?= e($isSelf ? 'ไม่สามารถลบบัญชีที่กำลังใช้งานอยู่ได้' : ($row['order_count'] > 0 ? 'ลบไม่ได้เนื่องจากมีประวัติคำสั่งซื้อ' : 'ต้องมีผู้ดูแลระบบอย่างน้อย 1 บัญชี')) ?>" class="btn h-9 min-w-14 border-border-default bg-bg-subtle px-3.5 text-small text-text-disabled opacity-70">ลบ</button>
                                    <?php endif ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>
