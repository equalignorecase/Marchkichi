<?php

declare(strict_types=1);

/** GET and POST /admin/login. */

$returnTo = local_path($_POST['return_to'] ?? $_GET['return_to'] ?? null, '/admin');
if (!str_starts_with($returnTo, '/admin') || str_starts_with($returnTo, '/admin/login')) {
    $returnTo = '/admin';
}

$pdo = Database::connection();
$auth = new Auth($pdo);

if (Auth::user() !== null && $auth->verifyAdmin((int) Auth::user()['id']) !== null) {
    header("Location: $returnTo", true, 303);

    return;
}

$email = '';
$errors = [];
$formError = null;
$status = 200;

if ($method === 'POST') {
    $input = static fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
    $email = mb_substr(trim(mb_scrub($input('email'), 'UTF-8')), 0, 254);
    $password = $input('password');

    if ($email === '') {
        $errors['email'] = 'กรุณากรอกอีเมล';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง เช่น admin@example.com';
    }
    if ($password === '') {
        $errors['password'] = 'กรุณากรอกรหัสผ่าน';
    }

    if (!csrf_valid()) {
        $formError = 'หน้านี้หมดอายุแล้ว กรุณากรอกรหัสผ่านแล้วลองอีกครั้ง';
        $errors = [];
        $status = 403;
    } elseif ($errors) {
        $status = 422;
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        if ($auth->isLocked($email, $ip)) {
            $formError = 'ลองเข้าสู่ระบบหลายครั้งเกินไป กรุณารอ 15 นาทีแล้วลองอีกครั้ง';
            $status = 429;
        } else {
            $result = $auth->attemptAdmin($email, $password, $ip);
            if ($result === 'ok') {
                $_SESSION['flash'] = ['ok' => true, 'message' => 'เข้าสู่ระบบแอดมินแล้ว'];
                header("Location: $returnTo", true, 303);

                return;
            }
            if ($result === 'forbidden') {
                $formError = 'บัญชีนี้ไม่มีสิทธิ์ผู้ดูแลระบบ';
                $status = 403;
            } else {
                $formError = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
                $status = 401;
            }
        }
    }
}

render('admin/login', [
    'title' => 'เข้าสู่ระบบแอดมิน | Marchkichi',
    'bare' => true,
    'returnTo' => $returnTo,
    'email' => $email,
    'errors' => $errors,
    'formError' => $formError,
    'signedInAsCustomer' => Auth::user() !== null && !Auth::isAdmin(),
], $status);
