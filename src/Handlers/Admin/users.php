<?php

declare(strict_types=1);

/** GET and POST /admin/users — list, search, filter, and delete users. */

$pdo = Database::connection();
$admin = admin_or_redirect($pdo, '/admin/users');
if ($admin === null) {
    return;
}

$repo = new UserRepository($pdo);

if ($method === 'POST') {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $userId = (int) filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $returnTo = local_path($_POST['return_to'] ?? null, '/admin/users');
    if (!str_starts_with($returnTo, '/admin/users')) {
        $returnTo = '/admin/users';
    }

    if (!csrf_valid()) {
        flash('error', 'หน้านี้หมดอายุแล้ว กรุณาลองอีกครั้ง');
    } elseif ($action === 'delete' && $userId > 0) {
        if ($userId === $admin['id']) {
            flash('error', 'ไม่สามารถลบบัญชีที่กำลังใช้งานอยู่ได้');
        } else {
            $target = $repo->find($userId);
            if ($target === null) {
                flash('error', 'ไม่พบบัญชีผู้ใช้นี้');
            } elseif ($target['role'] === 'admin' && $repo->adminCount() <= 1) {
                flash('error', 'ต้องมีผู้ดูแลระบบอย่างน้อย 1 บัญชี');
            } else {
                $result = $repo->delete($userId);
                if ($result === 'ok') {
                    flash('ok', 'ลบบัญชี “' . $target['name'] . '” แล้ว');
                } elseif ($result === 'has_orders') {
                    flash('error', 'ลบไม่ได้ เนื่องจากผู้ใช้นี้มีประวัติคำสั่งซื้ออยู่ในระบบ');
                } else {
                    flash('error', 'ไม่พบบัญชีผู้ใช้นี้');
                }
            }
        }
    }
    header("Location: $returnTo", true, 303);

    return;
}

$input = static fn (string $key): string => is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
$roleFilter = $input('role');
if (!in_array($roleFilter, ['all', 'admin', 'customer'], true)) {
    $roleFilter = 'all';
}
$keyword = mb_substr(mb_scrub($input('q'), 'UTF-8'), 0, 100);

$allMatched = $repo->allForAdmin($keyword);
$counts = ['all' => count($allMatched), 'admin' => 0, 'customer' => 0];
$users = [];

foreach ($allMatched as $row) {
    $key = $row['role'] === 'admin' ? 'admin' : 'customer';
    $counts[$key]++;
    if ($roleFilter === 'all' || $roleFilter === $key) {
        $users[] = $row;
    }
}

render_admin('users', [
    'title' => 'จัดการผู้ใช้ | หลังบ้าน Marchkichi',
    'active' => 'users',
    'admin' => $admin,
    'users' => $users,
    'counts' => $counts,
    'roleFilter' => $roleFilter,
    'keyword' => $keyword,
]);
