<?php

declare(strict_types=1);

/** GET /admin — overview dashboard. */

$pdo = Database::connection();
$admin = admin_or_redirect($pdo, '/admin');
if ($admin === null) {
    return;
}

$stats = (new AdminStatsRepository($pdo))->dashboard(new OrderRepository($pdo));

render_admin('dashboard', [
    'title' => 'ภาพรวมร้าน | หลังบ้าน Marchkichi',
    'active' => 'dashboard',
    'admin' => $admin,
    'stats' => $stats,
]);
