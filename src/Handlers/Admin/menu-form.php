<?php

declare(strict_types=1);

/** GET and POST /admin/menu/new and /admin/menu/{id}/edit. */

/** @var ?int $menuId */
$pdo = Database::connection();
$admin = admin_or_redirect($pdo, $path);
if ($admin === null) {
    return;
}

$repo = new MenuRepository($pdo);
$categories = $repo->allCategories();
$categoryIds = array_map(static fn (array $c): int => (int) $c['id'], $categories);
$existingImages = DishImage::listExisting();

$editing = $menuId !== null ? $repo->find($menuId) : null;
if ($menuId !== null && $editing === null) {
    render_admin('menu-form', [
        'title' => 'ไม่พบเมนูอาหาร | หลังบ้าน Marchkichi',
        'active' => 'menu',
        'admin' => $admin,
        'notFound' => true,
    ], 404);

    return;
}

$values = $editing !== null ? [
    'name_th' => (string) $editing['name_th'],
    'name_en' => (string) $editing['name_en'],
    'slug' => (string) $editing['slug'],
    'category_id' => (string) $editing['category_id'],
    'price' => rtrim(rtrim(number_format((float) $editing['price'], 2, '.', ''), '0'), '.'),
    'description_th' => (string) $editing['description_th'],
    'image' => (string) $editing['image'],
    'is_available' => (bool) $editing['is_available'],
    'sort_order' => (string) $editing['sort_order'],
    'recommended_order' => $editing['recommended_order'] !== null ? (string) $editing['recommended_order'] : '',
    'popular_order' => $editing['popular_order'] !== null ? (string) $editing['popular_order'] : '',
] : [
    'name_th' => '',
    'name_en' => '',
    'slug' => '',
    'category_id' => (string) ($categoryIds[0] ?? ''),
    'price' => '',
    'description_th' => '',
    'image' => $existingImages[0] ?? '',
    'is_available' => true,
    'sort_order' => '0',
    'recommended_order' => '',
    'popular_order' => '',
];

$errors = [];
$formError = null;
$status = 200;

if ($method === 'POST') {
    $values = [
        'name_th' => post_text('name_th', 150),
        'name_en' => post_text('name_en', 150),
        'slug' => strtolower(post_text('slug', 80)),
        'category_id' => post_text('category_id', 10),
        'price' => post_text('price', 20),
        'description_th' => post_text('description_th', 500),
        'image' => post_text('image', 100),
        'is_available' => ($_POST['is_available'] ?? '') === '1',
        'sort_order' => post_text('sort_order', 10),
        'recommended_order' => post_text('recommended_order', 10),
        'popular_order' => post_text('popular_order', 10),
    ];

    if ($values['name_th'] === '') {
        $errors['name_th'] = 'กรุณากรอกชื่อเมนูภาษาไทย';
    }
    if ($values['slug'] === '') {
        $errors['slug'] = 'กรุณากรอก Slug สำหรับ URL เช่น tonkotsu-ramen';
    } elseif (preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $values['slug']) !== 1) {
        $errors['slug'] = 'Slug ใช้ได้เฉพาะตัวอักษรภาษาอังกฤษพิมพ์เล็ก ตัวเลข และขีดกลาง (-)';
    } elseif ($repo->slugExists($values['slug'], $editing !== null ? (int) $editing['id'] : null)) {
        $errors['slug'] = 'Slug นี้ถูกใช้แล้ว กรุณาใช้ชื่ออื่น';
    }

    $categoryId = (int) $values['category_id'];
    if (!in_array($categoryId, $categoryIds, true)) {
        $errors['category_id'] = 'กรุณาเลือกหมวดหมู่ที่ถูกต้อง';
    }

    if ($values['price'] === '' || !is_numeric($values['price']) || (float) $values['price'] < 0 || (float) $values['price'] > 999999.99) {
        $errors['price'] = 'กรุณากรอกราคาเป็นตัวเลขตั้งแต่ 0 ขึ้นไป';
    }

    $parseOptionalInt = static function (string $raw, int $min, int $max, string $label) use (&$errors): ?int {
        if ($raw === '') {
            return null;
        }
        if (preg_match('/^\d+$/D', $raw) !== 1 || (int) $raw < $min || (int) $raw > $max) {
            $errors[$label] = "ต้องเป็นจำนวนเต็มตั้งแต่ $min ถึง $max";

            return null;
        }

        return (int) $raw;
    };

    $sortOrder = $parseOptionalInt($values['sort_order'] === '' ? '0' : $values['sort_order'], 0, 65535, 'sort_order') ?? 0;
    $recommendedOrder = $parseOptionalInt($values['recommended_order'], 1, 65535, 'recommended_order');
    $popularOrder = $parseOptionalInt($values['popular_order'], 1, 65535, 'popular_order');

    $upload = $_FILES['image_file'] ?? null;
    $hasUpload = is_array($upload) && (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    if (!$hasUpload && !DishImage::exists($values['image'])) {
        $errors['image'] = 'กรุณาเลือกรูปภาพที่มีอยู่ หรืออัปโหลดรูปภาพใหม่';
    }

    if (!csrf_valid()) {
        $formError = 'หน้านี้หมดอายุแล้ว กรุณาลองบันทึกอีกครั้ง';
        $errors = [];
        $status = 403;
    } elseif ($errors) {
        $status = 422;
    } else {
        $imageFilename = $values['image'];
        if ($hasUpload) {
            $saved = DishImage::saveUpload($upload, $values['slug']);
            if ($saved['error'] !== null) {
                $errors['image_file'] = $saved['error'];
                $status = 422;
            } else {
                $imageFilename = (string) $saved['filename'];
            }
        }

        if (!$errors) {
            $payload = [
                'category_id' => $categoryId,
                'slug' => $values['slug'],
                'name_th' => $values['name_th'],
                'name_en' => $values['name_en'],
                'description_th' => $values['description_th'],
                'price' => round((float) $values['price'], 2),
                'image' => $imageFilename,
                'is_available' => $values['is_available'],
                'sort_order' => $sortOrder,
                'recommended_order' => $recommendedOrder,
                'popular_order' => $popularOrder,
            ];
            if ($editing !== null) {
                $repo->update((int) $editing['id'], $payload);
                $_SESSION['flash'] = ['ok' => true, 'message' => 'อัปเดตเมนู “' . $values['name_th'] . '” แล้ว'];
            } else {
                $repo->create($payload);
                $_SESSION['flash'] = ['ok' => true, 'message' => 'เพิ่มเมนู “' . $values['name_th'] . '” แล้ว'];
            }
            header('Location: /admin/menu', true, 303);

            return;
        }
    }
}

render_admin('menu-form', [
    'title' => ($editing !== null ? 'แก้ไขเมนูอาหาร' : 'เพิ่มเมนูอาหาร') . ' | หลังบ้าน Marchkichi',
    'active' => 'menu',
    'admin' => $admin,
    'notFound' => false,
    'editing' => $editing,
    'categories' => $categories,
    'existingImages' => $existingImages,
    'values' => $values,
    'errors' => $errors,
    'formError' => $formError,
], $status);
