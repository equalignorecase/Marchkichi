<?php

declare(strict_types=1);

$returnTo = local_path($_POST['return_to'] ?? $_GET['return_to'] ?? null, '/');

if (Auth::user() !== null) {
    header("Location: $returnTo", true, 303);

    return;
}

$values = ['name' => '', 'email' => '', 'phone' => ''];
$accepted = false;
$errors = [];
$formError = null;
$status = 200;

if ($method === 'POST') {
    $input = static fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
    foreach (array_keys($values) as $key) {
        // Cut above every limit, so a value that is too long still reaches the checks below.
        $values[$key] = mb_substr(trim(mb_scrub($input($key), 'UTF-8')), 0, 255);
    }
    $password = $input('password');
    $confirmation = $input('password_confirmation');
    $accepted = $input('terms') === '1';

    // Thai numbers: 08x-xxx-xxxx, 02-xxx-xxxx, or the same starting with +66.
    $phone = preg_replace('/^\+66(?:\(?0\)?)?/', '0', (string) preg_replace('/[\s.\-]+/', '', $values['phone']));

    if ($values['name'] === '') {
        $errors['name'] = 'กรุณากรอกชื่อ–นามสกุล';
    } elseif (mb_strlen($values['name']) > 150) {
        $errors['name'] = 'ชื่อ–นามสกุลยาวเกิน 150 ตัวอักษร';
    }

    if ($values['email'] === '') {
        $errors['email'] = 'กรุณากรอกอีเมล';
    } elseif (filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง เช่น name@example.com';
    }

    if ($values['phone'] === '') {
        $errors['phone'] = 'กรุณากรอกเบอร์โทรศัพท์';
    } elseif (preg_match('/^0(?:[689]\d{8}|[2-57]\d{7})$/D', (string) $phone) !== 1) {
        $errors['phone'] = 'เบอร์โทรศัพท์ไม่ถูกต้อง เช่น 081 234 5678';
    }

    // bcrypt reads only the first 72 bytes, and one Thai character is 3 bytes.
    if ($password === '') {
        $errors['password'] = 'กรุณากรอกรหัสผ่าน';
    } elseif (mb_strlen($password) < 8) {
        $errors['password'] = 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
    } elseif (strlen($password) > 72 || str_contains($password, "\0")) {
        $errors['password'] = 'รหัสผ่านยาวเกินไป ใช้ได้สูงสุด 72 ตัวอักษรอังกฤษ หรือ 24 ตัวอักษรไทย';
    } elseif ($confirmation === '') {
        $errors['password_confirmation'] = 'กรุณากรอกรหัสผ่านอีกครั้ง';
    } elseif (!hash_equals($password, $confirmation)) {
        $errors['password_confirmation'] = 'รหัสผ่านไม่ตรงกัน';
    }

    if (!$accepted) {
        $errors['terms'] = 'กรุณายอมรับเงื่อนไขก่อนสมัครสมาชิก';
    }

    if (!csrf_valid()) {
        $formError = 'หน้านี้หมดอายุแล้ว กรุณากรอกรหัสผ่านแล้วลองอีกครั้ง';
        $errors = [];
        $status = 403;
    } elseif ($errors) {
        $status = 422;
    } elseif ((new Auth(Database::connection()))->register($values['name'], $values['email'], (string) $phone, $password)) {
        $_SESSION['flash'] = ['ok' => true, 'message' => 'สมัครสมาชิกสำเร็จ เข้าสู่ระบบแล้ว'];
        header("Location: $returnTo", true, 303);

        return;
    } else {
        $errors['email'] = 'อีเมลนี้มีบัญชีอยู่แล้ว กรุณาเข้าสู่ระบบหรือใช้อีเมลอื่น';
        $status = 422;
    }
}

render('register', [
    'title' => 'สมัครสมาชิก | Marchkichi',
    'bare' => true,
    'returnTo' => $returnTo,
    'values' => $values,
    'accepted' => $accepted,
    'errors' => $errors,
    'formError' => $formError,
], $status);
