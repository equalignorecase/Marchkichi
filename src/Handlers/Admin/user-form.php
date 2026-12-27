<?php

declare(strict_types=1);

/** GET and POST /admin/users/new and /admin/users/{id}/edit. */

/** @var ?int $editUserId */
$pdo = Database::connection();
$admin = admin_or_redirect($pdo, $path);
if ($admin === null) {
    return;
}

$repo = new UserRepository($pdo);
$editing = $editUserId !== null ? $repo->find($editUserId) : null;
if ($editUserId !== null && $editing === null) {
    render_admin('user-form', [
        'title' => 'ไม่พบบัญชีผู้ใช้ | หลังบ้าน Marchkichi',
        'active' => 'users',
        'admin' => $admin,
        'notFound' => true,
    ], 404);

    return;
}

$isSelf = $editing !== null && $editing['id'] === $admin['id'];
$values = $editing !== null ? [
    'name' => $editing['name'],
    'email' => $editing['email'],
    'phone' => $editing['phone'],
    'role' => $editing['role'],
] : [
    'name' => '',
    'email' => '',
    'phone' => '',
    'role' => 'customer',
];

$errors = [];
$formError = null;
$status = 200;

if ($method === 'POST') {
    $input = static fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
    $values = [
        'name' => mb_substr(trim(mb_scrub($input('name'), 'UTF-8')), 0, 255),
        'email' => mb_substr(trim(mb_scrub($input('email'), 'UTF-8')), 0, 255),
        'phone' => mb_substr(trim(mb_scrub($input('phone'), 'UTF-8')), 0, 255),
        'role' => $input('role'),
    ];
    $password = $input('password');
    $confirmation = $input('password_confirmation');

    if ($values['name'] === '') {
        $errors['name'] = 'กรุณากรอกชื่อ–นามสกุล';
    } elseif (mb_strlen($values['name']) > 150) {
        $errors['name'] = 'ชื่อ–นามสกุลยาวเกิน 150 ตัวอักษร';
    }

    if ($values['email'] === '') {
        $errors['email'] = 'กรุณากรอกอีเมล';
    } elseif (mb_strlen($values['email']) > 254 || filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง เช่น name@example.com';
    } elseif ($repo->emailExists($values['email'], $editing !== null ? $editing['id'] : null)) {
        $errors['email'] = 'อีเมลนี้มีบัญชีอยู่แล้ว';
    }

    $normalizedPhone = '';
    if ($values['phone'] !== '') {
        $parsed = thai_phone($values['phone']);
        if ($parsed === null) {
            $errors['phone'] = 'เบอร์โทรศัพท์ไม่ถูกต้อง เช่น 081 234 5678';
        } else {
            $normalizedPhone = $parsed;
        }
    }

    if (!isset(UserRepository::ROLES[$values['role']])) {
        $errors['role'] = 'กรุณาเลือกสิทธิ์ผู้ใช้ที่ถูกต้อง';
    } elseif ($isSelf && $values['role'] !== 'admin') {
        $errors['role'] = 'ไม่สามารถลดสิทธิ์บัญชีที่กำลังใช้งานอยู่ได้';
    } elseif ($editing !== null && $editing['role'] === 'admin' && $values['role'] !== 'admin' && $repo->adminCount() <= 1) {
        $errors['role'] = 'ต้องมีผู้ดูแลระบบอย่างน้อย 1 บัญชี';
    }

    $mustSetPassword = $editing === null;
    if ($mustSetPassword && $password === '') {
        $errors['password'] = 'กรุณากรอกรหัสผ่าน';
    } elseif ($password !== '') {
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
        } elseif (strlen($password) > 72 || str_contains($password, "\0")) {
            $errors['password'] = 'รหัสผ่านยาวเกินไป ใช้ได้สูงสุด 72 ตัวอักษรอังกฤษ หรือ 24 ตัวอักษรไทย';
        } elseif ($confirmation === '') {
            $errors['password_confirmation'] = 'กรุณากรอกรหัสผ่านอีกครั้ง';
        } elseif (!hash_equals($password, $confirmation)) {
            $errors['password_confirmation'] = 'รหัสผ่านไม่ตรงกัน';
        }
    }

    if (!csrf_valid()) {
        $formError = 'หน้านี้หมดอายุแล้ว กรุณาลองบันทึกอีกครั้ง';
        $errors = [];
        $status = 403;
    } elseif ($errors) {
        $status = 422;
    } else {
        if ($editing !== null) {
            $repo->update(
                $editing['id'],
                $values['name'],
                $values['email'],
                $normalizedPhone,
                $values['role'],
                $password !== '' ? $password : null,
            );
            flash('ok', 'อัปเดตข้อมูลบัญชี “' . $values['name'] . '” แล้ว');
        } else {
            $repo->create($values['name'], $values['email'], $normalizedPhone, $values['role'], $password);
            flash('ok', 'เพิ่มบัญชี “' . $values['name'] . '” แล้ว');
        }
        header('Location: /admin/users', true, 303);

        return;
    }
}

render_admin('user-form', [
    'title' => ($editing !== null ? 'แก้ไขผู้ใช้' : 'เพิ่มผู้ใช้ใหม่') . ' | หลังบ้าน Marchkichi',
    'active' => 'users',
    'admin' => $admin,
    'notFound' => false,
    'editing' => $editing,
    'isSelf' => $isSelf,
    'values' => $values,
    'errors' => $errors,
    'formError' => $formError,
], $status);
