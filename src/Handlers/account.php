<?php

declare(strict_types=1);

/** GET and POST /account. */

$user = customer_or_login('/account');
if ($user === null) {
    return;
}

$auth = new Auth(Database::connection());
$profile = $auth->findProfile($user['id']);
if ($profile === null) {
    Auth::logout();
    header('Location: /login', true, 303);

    return;
}

$values = ['name' => $profile['name'], 'phone' => $profile['phone']];
$profileErrors = [];
$profileFormError = null;
$passwordErrors = [];
$passwordFormError = null;
$status = 200;

if ($method === 'POST') {
    $input = static fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
    $action = $input('action');

    if ($action === 'profile') {
        $values['name'] = mb_substr(trim(mb_scrub($input('name'), 'UTF-8')), 0, 255);
        $values['phone'] = mb_substr(trim(mb_scrub($input('phone'), 'UTF-8')), 0, 255);
        $phone = thai_phone($values['phone']);

        if ($values['name'] === '') {
            $profileErrors['name'] = 'กรุณากรอกชื่อ–นามสกุล';
        } elseif (mb_strlen($values['name']) > 150) {
            $profileErrors['name'] = 'ชื่อ–นามสกุลยาวเกิน 150 ตัวอักษร';
        }

        if ($values['phone'] === '') {
            $profileErrors['phone'] = 'กรุณากรอกเบอร์โทรศัพท์';
        } elseif ($phone === null) {
            $profileErrors['phone'] = 'เบอร์โทรศัพท์ไม่ถูกต้อง เช่น 081 234 5678';
        }

        if (!csrf_valid()) {
            $profileFormError = 'หน้านี้หมดอายุแล้ว กรุณาลองบันทึกอีกครั้ง';
            $profileErrors = [];
            $status = 403;
        } elseif ($profileErrors) {
            $status = 422;
        } else {
            $auth->updateProfile($profile['id'], $values['name'], (string) $phone);
            $_SESSION['flash'] = ['ok' => true, 'message' => 'บันทึกข้อมูลส่วนตัวแล้ว'];
            header('Location: /account', true, 303);

            return;
        }
    } elseif ($action === 'password') {
        $currentPassword = $input('current_password');
        $newPassword = $input('new_password');
        $confirmation = $input('new_password_confirmation');

        if ($currentPassword === '') {
            $passwordErrors['current_password'] = 'กรุณากรอกรหัสผ่านปัจจุบัน';
        }

        if ($newPassword === '') {
            $passwordErrors['new_password'] = 'กรุณากรอกรหัสผ่านใหม่';
        } elseif (mb_strlen($newPassword) < 8) {
            $passwordErrors['new_password'] = 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
        } elseif (strlen($newPassword) > 72 || str_contains($newPassword, "\0")) {
            $passwordErrors['new_password'] = 'รหัสผ่านยาวเกินไป ใช้ได้สูงสุด 72 ตัวอักษรอังกฤษ หรือ 24 ตัวอักษรไทย';
        } elseif ($confirmation === '') {
            $passwordErrors['new_password_confirmation'] = 'กรุณากรอกรหัสผ่านใหม่อีกครั้ง';
        } elseif (!hash_equals($newPassword, $confirmation)) {
            $passwordErrors['new_password_confirmation'] = 'รหัสผ่านใหม่ไม่ตรงกัน';
        }

        if (!csrf_valid()) {
            $passwordFormError = 'หน้านี้หมดอายุแล้ว กรุณากรอกรหัสผ่านแล้วลองอีกครั้ง';
            $passwordErrors = [];
            $status = 403;
        } elseif ($passwordErrors) {
            $status = 422;
        } elseif ($auth->changePassword($profile['id'], $currentPassword, $newPassword)) {
            $_SESSION['flash'] = ['ok' => true, 'message' => 'เปลี่ยนรหัสผ่านแล้ว'];
            header('Location: /account', true, 303);

            return;
        } else {
            $passwordErrors['current_password'] = 'รหัสผ่านปัจจุบันไม่ถูกต้อง';
            $status = 422;
        }
    } else {
        $status = 400;
    }
}

render('account/index', [
    'title' => 'บัญชีของฉัน | Marchkichi',
    'profile' => $profile,
    'values' => $values,
    'profileErrors' => $profileErrors,
    'profileFormError' => $profileFormError,
    'passwordErrors' => $passwordErrors,
    'passwordFormError' => $passwordFormError,
], $status);
