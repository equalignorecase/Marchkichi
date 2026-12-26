<?php

declare(strict_types=1);

/** GET and POST /addresses. */

$user = customer_or_login('/addresses');
if ($user === null) {
    return;
}

$pdo = Database::connection();
$repo = new AddressRepository($pdo);
$auth = new Auth($pdo);
$profile = $auth->findProfile($user['id']);
if ($profile === null) {
    Auth::logout();
    header('Location: /login', true, 303);

    return;
}

$addresses = $repo->allForUser($user['id']);
$editId = (int) filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editing = $editId > 0 ? $repo->findForUser($user['id'], $editId) : null;

$blank = [
    'recipient' => $profile['name'],
    'phone' => $profile['phone'],
] + array_fill_keys(AddressRepository::FIELDS, '');
$values = $editing !== null
    ? array_intersect_key($editing, array_flip(AddressRepository::FIELDS))
    : $blank;
$makeDefault = $editing !== null ? $editing['is_default'] : $addresses === [];
$errors = [];
$formError = null;
$status = 200;

if ($method === 'POST') {
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $targetId = (int) filter_input(INPUT_POST, 'address_id', FILTER_VALIDATE_INT);

    if (!csrf_valid()) {
        $formError = 'หน้านี้หมดอายุแล้ว กรุณาลองอีกครั้ง';
        $status = 403;
    } elseif ($action === 'default' && $targetId > 0) {
        if ($repo->setDefault($user['id'], $targetId)) {
            $_SESSION['flash'] = ['ok' => true, 'message' => 'ตั้งเป็นที่อยู่หลักแล้ว'];
        }
        header('Location: /addresses', true, 303);

        return;
    } elseif ($action === 'delete' && $targetId > 0) {
        if ($repo->delete($user['id'], $targetId)) {
            $_SESSION['flash'] = ['ok' => true, 'message' => 'ลบที่อยู่จัดส่งแล้ว'];
        }
        header('Location: /addresses', true, 303);

        return;
    } elseif ($action === 'save') {
        $editing = $targetId > 0 ? $repo->findForUser($user['id'], $targetId) : null;
        $validated = AddressRepository::validate(true);
        $values = $validated['values'];
        $errors = $validated['errors'];
        $makeDefault = ($_POST['is_default'] ?? '') === '1';

        if ($errors) {
            $status = 422;
        } elseif ($editing !== null) {
            $repo->update($user['id'], $editing['id'], ['phone' => (string) $validated['phone']] + $values, $makeDefault);
            $_SESSION['flash'] = ['ok' => true, 'message' => 'อัปเดตที่อยู่จัดส่งแล้ว'];
            header('Location: /addresses', true, 303);

            return;
        } elseif ($repo->create($user['id'], ['phone' => (string) $validated['phone']] + $values, $makeDefault) !== null) {
            $_SESSION['flash'] = ['ok' => true, 'message' => 'บันทึกที่อยู่จัดส่งแล้ว'];
            header('Location: /addresses', true, 303);

            return;
        } else {
            $formError = 'บันทึกที่อยู่ได้สูงสุด ' . AddressRepository::MAX_PER_USER . ' รายการ กรุณาลบที่อยู่เดิมก่อนเพิ่มใหม่';
            $status = 422;
        }
    } else {
        $status = 400;
    }
}

render('account/addresses', [
    'title' => 'ที่อยู่จัดส่ง | Marchkichi',
    'addresses' => $addresses,
    'editing' => $editing,
    'values' => $values,
    'makeDefault' => $makeDefault,
    'errors' => $errors,
    'formError' => $formError,
], $status);
