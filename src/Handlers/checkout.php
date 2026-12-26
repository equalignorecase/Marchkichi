<?php

declare(strict_types=1);

/** GET and POST /checkout. The cart stays until the order is saved. */

$user = customer_or_login('/checkout');
if ($user === null) {
    return;
}

$pdo = Database::connection();
$orders = new OrderRepository($pdo);
$addresses = new AddressRepository($pdo);
$token = is_string($_POST['checkout_token'] ?? null) ? $_POST['checkout_token'] : '';

// The same form sent again, for example after going back, leads to the order it already made.
if ($method === 'POST' && preg_match('/^[0-9a-f]{32}$/D', $token) === 1) {
    $existing = $orders->referenceForToken($user['id'], $token);
    if ($existing !== null) {
        header("Location: /orders/$existing/confirmation", true, 303);

        return;
    }
}

$items = (new MenuRepository($pdo))->findMany(array_keys(Cart::quantities()));
$lines = Cart::lines($items);
if ($lines === [] || Cart::hasSoldOut($lines)) {
    // The cart page explains what to do in both cases.
    header('Location: /cart', true, 303);

    return;
}

$subtotal = Cart::subtotal($items);
$deliveryFee = delivery_fee($subtotal);
$total = $subtotal + $deliveryFee;
$_SESSION['checkout_token'] ??= bin2hex(random_bytes(16));

$savedAddresses = $addresses->allForUser($user['id']);
$requestedAddressId = (int) filter_input(INPUT_GET, 'address', FILTER_VALIDATE_INT);
$selectedAddress = null;
if ($requestedAddressId > 0) {
    foreach ($savedAddresses as $saved) {
        if ($saved['id'] === $requestedAddressId) {
            $selectedAddress = $saved;
            break;
        }
    }
} elseif ($savedAddresses !== []) {
    $selectedAddress = $savedAddresses[0];
}

$values = $selectedAddress !== null
    ? array_intersect_key($selectedAddress, array_flip(OrderRepository::DELIVERY_FIELDS))
    : $orders->deliveryDefaults($user['id']);
$selectedAddressId = $selectedAddress['id'] ?? null;
$saveAddress = $savedAddresses === [];
$paymentMethod = 'promptpay';
$errors = [];
$formError = null;
$status = 200;

if ($method === 'POST') {
    $validated = AddressRepository::validate(false);
    $values = $validated['values'];
    $errors = $validated['errors'];
    $phone = $validated['phone'];
    $saveAddress = ($_POST['save_address'] ?? '') === '1';
    $selectedAddressId = null;

    $paymentMethod = is_string($_POST['payment_method'] ?? null) ? $_POST['payment_method'] : '';
    if (!isset(OrderRepository::PAYMENT_METHODS[$paymentMethod])) {
        $errors['payment_method'] = 'กรุณาเลือกวิธีชำระเงิน';
    }

    if (!csrf_valid() || !hash_equals($_SESSION['checkout_token'], $token)) {
        $formError = 'หน้านี้หมดอายุแล้ว กรุณาตรวจสอบข้อมูลแล้วกดยืนยันอีกครั้ง';
        $errors = [];
        $status = 403;
    } elseif ($errors) {
        $status = 422;
    } elseif (($_POST['shown_total'] ?? null) !== number_format($total, 2, '.', '')) {
        // The cart changed in another tab, or a price changed: the customer must see the new total first.
        $formError = 'รายการหรือราคาในตะกร้าเปลี่ยนไป กรุณาตรวจสอบยอดรวมใหม่แล้วกดยืนยันอีกครั้ง';
        $status = 409;
    } else {
        $delivery = ['phone' => (string) $phone] + $values;
        $reference = $orders->create($user['id'], $token, $delivery, $paymentMethod, $lines, $subtotal, $deliveryFee);
        if ($saveAddress) {
            $addresses->saveFromCheckout($user['id'], $delivery);
        }
        Cart::clear();
        unset($_SESSION['checkout_token']);
        flash('ok', $paymentMethod === 'promptpay' ? "สร้างคำสั่งซื้อ $reference แล้ว กรุณาชำระเงิน" : "ได้รับคำสั่งซื้อ $reference แล้ว");
        header("Location: /orders/$reference/" . ($paymentMethod === 'promptpay' ? 'payment' : 'confirmation'), true, 303);

        return;
    }
}

render('checkout', [
    'title' => 'ชำระเงิน | Marchkichi',
    'lines' => $lines,
    'subtotal' => $subtotal,
    'deliveryFee' => $deliveryFee,
    'total' => $total,
    'values' => $values,
    'savedAddresses' => $savedAddresses,
    'selectedAddressId' => $selectedAddressId,
    'saveAddress' => $saveAddress,
    'paymentMethod' => $paymentMethod,
    'errors' => $errors,
    'formError' => $formError,
], $status);
