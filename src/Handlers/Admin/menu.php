<?php

declare(strict_types=1);

/** GET and POST /admin/menu — list, quick-toggle availability, and delete dishes. */

$pdo = Database::connection();
$admin = admin_or_redirect($pdo, '/admin/menu');
if ($admin === null) {
    return;
}

$repo = new MenuRepository($pdo);

if ($method === 'POST') {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $itemId = (int) filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
    $returnTo = local_path($_POST['return_to'] ?? null, '/admin/menu');
    if (!str_starts_with($returnTo, '/admin')) {
        $returnTo = '/admin/menu';
    }

    if (!csrf_valid()) {
        $_SESSION['flash'] = ['ok' => false, 'message' => 'หน้านี้หมดอายุแล้ว กรุณาลองอีกครั้ง'];
    } elseif ($action === 'toggle' && $itemId > 0) {
        $nowAvailable = $repo->toggleAvailable($itemId);
        if ($nowAvailable !== null) {
            $_SESSION['flash'] = ['ok' => true, 'message' => $nowAvailable ? 'เปิดขายเมนูแล้ว' : 'ปรับสถานะเป็นหมดชั่วคราวแล้ว'];
        }
    } elseif ($action === 'delete' && $itemId > 0) {
        if ($repo->delete($itemId)) {
            $_SESSION['flash'] = ['ok' => true, 'message' => 'ลบเมนูอาหารแล้ว'];
        }
    }
    header("Location: $returnTo", true, 303);

    return;
}

$input = static fn (string $key): string => is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
$category = $input('category');
$keyword = mb_substr(mb_scrub($input('q'), 'UTF-8'), 0, 100);

render_admin('menu', [
    'title' => 'จัดการเมนูอาหาร | หลังบ้าน Marchkichi',
    'active' => 'menu',
    'admin' => $admin,
    'categories' => $repo->allCategories(),
    'category' => $category,
    'keyword' => $keyword,
    'items' => $repo->allForAdmin($category !== '' ? $category : null, $keyword),
]);
