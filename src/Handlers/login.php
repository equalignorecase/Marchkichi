<?php

declare(strict_types=1);

$returnTo = local_path($_POST['return_to'] ?? $_GET['return_to'] ?? null, '/');

if (Auth::user() !== null) {
    header("Location: $returnTo", true, 303);

    return;
}

$email = '';
$errors = [];
$formError = null;
$status = 200;

if ($method === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? mb_substr(mb_scrub(trim($_POST['email']), 'UTF-8'), 0, 254) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if ($email === '') {
        $errors['email'] = 'กรุณากรอกอีเมล';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง เช่น name@example.com';
    }
    if ($password === '') {
        $errors['password'] = 'กรุณากรอกรหัสผ่าน';
    }

    if (!csrf_valid()) {
        $formError = 'หน้านี้หมดอายุแล้ว กรุณาเข้าสู่ระบบอีกครั้ง';
        $errors = [];
        $status = 403;
    } elseif ($errors) {
        $status = 422;
    } else {
        $auth = new Auth(Database::connection());
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        if ($auth->isLocked($email, $ip)) {
            $formError = 'ลองผิดหลายครั้งเกินไป กรุณารอ ' . Auth::LOCK_MINUTES . ' นาทีแล้วลองอีกครั้ง';
            $status = 429;
        } elseif ($auth->attempt($email, $password, $ip)) {
            flash('ok', 'เข้าสู่ระบบแล้ว');
            header("Location: $returnTo", true, 303);

            return;
        } else {
            $formError = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
            $status = 422;
        }
    }
}

render('auth/login', [
    'title' => 'เข้าสู่ระบบ | Marchkichi',
    'bare' => true,
    'returnTo' => $returnTo,
    'email' => $email,
    'errors' => $errors,
    'formError' => $formError,
], $status);
