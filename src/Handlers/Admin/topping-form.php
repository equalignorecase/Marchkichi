<?php

declare(strict_types=1);

/** GET and POST /admin/toppings/new and /admin/toppings/{id}/edit. */

/** @var ?string $toppingId */
$pdo = Database::connection();
$admin = admin_or_redirect($pdo, $path);
if ($admin === null) {
    return;
}

$toppingRepo = new ToppingRepository();
$categories = (new MenuRepository($pdo))->allCategories();
$validCategorySlugs = array_column($categories, 'slug');

$editing = $toppingId !== null ? $toppingRepo->find($toppingId) : null;
if ($toppingId !== null && $editing === null) {
    render_admin('topping-form', [
        'title' => 'ไม่พบ Topping | หลังบ้าน Marchkichi',
        'active' => 'toppings',
        'admin' => $admin,
        'notFound' => true,
    ], 404);

    return;
}

$values = $editing !== null ? [
    'id' => $editing['id'],
    'name_th' => $editing['name_th'],
    'price' => rtrim(rtrim(number_format($editing['price'], 2, '.', ''), '0'), '.'),
    'categories' => $editing['categories'],
    'is_available' => $editing['is_available'],
] : [
    'id' => '',
    'name_th' => '',
    'price' => '',
    'categories' => [],
    'is_available' => true,
];

$errors = [];
$formError = null;
$status = 200;

if ($method === 'POST') {
    $rawCategories = is_array($_POST['categories'] ?? null) ? array_values(array_filter($_POST['categories'], 'is_string')) : [];
    $selectedCategories = array_values(array_unique(array_filter(
        $rawCategories,
        static fn (string $slug): bool => in_array($slug, $validCategorySlugs, true)
    )));
    $values = [
        'id' => strtolower(post_text('id', 60)),
        'name_th' => post_text('name_th', 100),
        'price' => post_text('price', 20),
        'categories' => $selectedCategories,
        'is_available' => ($_POST['is_available'] ?? '') === '1',
    ];

    if ($values['name_th'] === '') {
        $errors['name_th'] = 'กรุณากรอกชื่อ Topping';
    }
    if ($values['id'] === '') {
        $errors['id'] = 'กรุณากรอกรหัส (Slug) เช่น onsen-egg';
    } elseif (preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $values['id']) !== 1) {
        $errors['id'] = 'รหัสใช้ได้เฉพาะตัวอักษรภาษาอังกฤษพิมพ์เล็ก ตัวเลข และขีดกลาง (-)';
    } elseif ($toppingRepo->idExists($values['id'], $editing['id'] ?? null)) {
        $errors['id'] = 'รหัสนี้ถูกใช้แล้ว กรุณาใช้รหัสอื่น';
    }

    if ($values['price'] === '' || !is_numeric($values['price']) || (float) $values['price'] < 0 || (float) $values['price'] > 99999.99) {
        $errors['price'] = 'กรุณากรอกราคาเป็นตัวเลขตั้งแต่ 0 ขึ้นไป';
    }

    if ($values['categories'] === []) {
        $errors['categories'] = 'กรุณาเลือกอย่างน้อย 1 หมวดหมู่ที่ใช้ Topping นี้ได้';
    }

    if (!csrf_valid()) {
        $formError = 'หน้านี้หมดอายุแล้ว กรุณาลองบันทึกอีกครั้ง';
        $errors = [];
        $status = 403;
    } elseif ($errors) {
        $status = 422;
    } else {
        $payload = [
            'id' => $values['id'],
            'name_th' => $values['name_th'],
            'price' => round((float) $values['price'], 2),
            'categories' => $values['categories'],
            'is_available' => $values['is_available'],
        ];
        if ($editing !== null) {
            $toppingRepo->update($editing['id'], $payload);
            flash('ok', 'อัปเดต Topping “' . $values['name_th'] . '” แล้ว');
        } else {
            $toppingRepo->create($payload);
            flash('ok', 'เพิ่ม Topping “' . $values['name_th'] . '” แล้ว');
        }
        header('Location: /admin/toppings', true, 303);

        return;
    }
}

render_admin('topping-form', [
    'title' => ($editing !== null ? 'แก้ไข Topping' : 'เพิ่ม Topping ใหม่') . ' | หลังบ้าน Marchkichi',
    'active' => 'toppings',
    'admin' => $admin,
    'notFound' => false,
    'editing' => $editing,
    'categories' => $categories,
    'values' => $values,
    'errors' => $errors,
    'formError' => $formError,
], $status);
