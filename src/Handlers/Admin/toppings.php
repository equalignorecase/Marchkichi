<?php

declare(strict_types=1);

/** GET and POST /admin/toppings — list, filter, toggle availability, and delete toppings. */

$pdo = Database::connection();
$admin = admin_or_redirect($pdo, '/admin/toppings');
if ($admin === null) {
    return;
}

$toppingRepo = new ToppingRepository();
$menuRepo = new MenuRepository($pdo);
$categories = $menuRepo->allCategories();
$categoryNames = array_column($categories, 'name_th', 'slug');

if ($method === 'POST') {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $toppingId = is_string($_POST['topping_id'] ?? null) ? trim($_POST['topping_id']) : '';
    $returnTo = local_path($_POST['return_to'] ?? null, '/admin/toppings');
    if (!str_starts_with($returnTo, '/admin/toppings')) {
        $returnTo = '/admin/toppings';
    }

    if (!csrf_valid()) {
        flash('error', 'หน้านี้หมดอายุแล้ว กรุณาลองอีกครั้ง');
    } elseif ($action === 'toggle' && $toppingId !== '') {
        $next = $toppingRepo->toggleAvailable($toppingId);
        if ($next !== null) {
            flash('ok', $next ? 'เปิดขาย Topping แล้ว' : 'ตั้งสถานะ Topping เป็นหมดชั่วคราวแล้ว');
        }
    } elseif ($action === 'delete' && $toppingId !== '') {
        $existing = $toppingRepo->find($toppingId);
        if ($existing !== null && $toppingRepo->delete($toppingId)) {
            flash('ok', 'ลบ Topping “' . $existing['name_th'] . '” แล้ว');
        }
    }
    header("Location: $returnTo", true, 303);

    return;
}

$input = static fn (string $key): string => is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
$category = $input('category');
$keyword = mb_substr(mb_scrub($input('q'), 'UTF-8'), 0, 100);

render_admin('toppings', [
    'title' => 'จัดการ Topping | หลังบ้าน Marchkichi',
    'active' => 'toppings',
    'admin' => $admin,
    'categories' => $categories,
    'categoryNames' => $categoryNames,
    'category' => $category,
    'keyword' => $keyword,
    'toppings' => $toppingRepo->all($category !== '' ? $category : null, $keyword),
]);
