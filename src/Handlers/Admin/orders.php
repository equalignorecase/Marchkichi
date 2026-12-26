<?php

declare(strict_types=1);

/** GET /admin/orders — filterable list of all orders. */

$pdo = Database::connection();
$admin = admin_or_redirect($pdo, '/admin/orders');
if ($admin === null) {
    return;
}

$input = static fn (string $key): string => is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
$filter = $input('status');
if (!in_array($filter, ['all', 'pending', 'active', 'delivered', 'cancelled'], true)) {
    $filter = 'all';
}
$keyword = mb_substr(mb_scrub($input('q'), 'UTF-8'), 0, 100);

$repo = new OrderRepository($pdo);
$allMatched = $repo->allForAdmin('all', $keyword, 200);
$counts = ['all' => count($allMatched), 'pending' => 0, 'active' => 0, 'delivered' => 0, 'cancelled' => 0];
$orders = [];

foreach ($allMatched as $order) {
    $group = match (true) {
        $order['state'] === 'cancelled' => 'cancelled',
        $order['state'] === 'delivered' => 'delivered',
        $order['state'] === 'active' => 'active',
        default => 'pending',
    };
    $counts[$group]++;
    if ($filter === 'all' || $filter === $group) {
        $orders[] = $order;
    }
}

render_admin('orders', [
    'title' => 'จัดการออเดอร์ | หลังบ้าน Marchkichi',
    'active' => 'orders',
    'admin' => $admin,
    'orders' => $orders,
    'counts' => $counts,
    'filter' => $filter,
    'keyword' => $keyword,
]);
