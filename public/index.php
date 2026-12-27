<?php

declare(strict_types=1);

$root = dirname(__DIR__);
require "$root/src/Core/helpers.php";
require "$root/src/Core/Database.php";
require "$root/src/Core/Cart.php";
require "$root/src/Core/Auth.php";
require "$root/src/Core/DishImage.php";
require "$root/src/Repositories/MenuRepository.php";
require "$root/src/Repositories/ToppingRepository.php";
require "$root/src/Repositories/AddressRepository.php";
require "$root/src/Repositories/OrderRepository.php";
require "$root/src/Repositories/UserRepository.php";
require "$root/src/Repositories/AdminStatsRepository.php";

ini_set('display_errors', '0');
session_name('marchkichi_session');
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'use_strict_mode' => true,
]);

$path = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    if ($path === '/cart/items') {
        require "$root/src/Handlers/cart-add.php";
    } elseif ($path === '/login' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        require "$root/src/Handlers/login.php";
    } elseif ($path === '/register' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        require "$root/src/Handlers/register.php";
    } elseif ($path === '/account' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        require "$root/src/Handlers/account.php";
    } elseif ($path === '/addresses' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        require "$root/src/Handlers/addresses.php";
    } elseif ($path === '/admin/login' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        require "$root/src/Handlers/Admin/login.php";
    } elseif ($path === '/admin' && in_array($method, ['GET', 'HEAD'], true)) {
        require "$root/src/Handlers/Admin/dashboard.php";
    } elseif ($path === '/admin/orders' && in_array($method, ['GET', 'HEAD'], true)) {
        require "$root/src/Handlers/Admin/orders.php";
    } elseif (preg_match('#^/admin/orders/(MK[2-9A-Z]{8})$#D', $path, $match) === 1 && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        $reference = $match[1];
        require "$root/src/Handlers/Admin/order-detail.php";
    } elseif ($path === '/admin/menu' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        require "$root/src/Handlers/Admin/menu.php";
    } elseif ($path === '/admin/menu/new' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        $menuId = null;
        require "$root/src/Handlers/Admin/menu-form.php";
    } elseif (preg_match('#^/admin/menu/(\d+)/edit$#D', $path, $match) === 1 && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        $menuId = (int) $match[1];
        require "$root/src/Handlers/Admin/menu-form.php";
    } elseif ($path === '/admin/toppings' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        require "$root/src/Handlers/Admin/toppings.php";
    } elseif ($path === '/admin/toppings/new' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        $toppingId = null;
        require "$root/src/Handlers/Admin/topping-form.php";
    } elseif (preg_match('#^/admin/toppings/([a-z0-9-]+)/edit$#D', $path, $match) === 1 && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        $toppingId = $match[1];
        require "$root/src/Handlers/Admin/topping-form.php";
    } elseif ($path === '/admin/users' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        require "$root/src/Handlers/Admin/users.php";
    } elseif ($path === '/admin/users/new' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        $editUserId = null;
        require "$root/src/Handlers/Admin/user-form.php";
    } elseif (preg_match('#^/admin/users/(\d+)/edit$#D', $path, $match) === 1 && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        $editUserId = (int) $match[1];
        require "$root/src/Handlers/Admin/user-form.php";
    } elseif ($path === '/cart/update' && $method === 'POST') {
        require "$root/src/Handlers/cart-update.php";
    } elseif ($path === '/logout' && $method === 'POST') {
        if (csrf_valid()) {
            Auth::logout();
            $_SESSION['flash'] = ['ok' => true, 'message' => 'ออกจากระบบแล้ว'];
        }
        header('Location: /', true, 303);
    } elseif ($path === '/checkout' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        require "$root/src/Handlers/checkout.php";
    } elseif (preg_match('#^/orders/(MK[2-9A-Z]{8})(?:/(payment|confirmation|pay|fail|retry|cancel))?$#D', $path, $match) === 1 && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        [$reference, $action] = [$match[1], $match[2] ?? ''];
        require "$root/src/Handlers/order.php";
    } elseif ($method !== 'GET' && $method !== 'HEAD') {
        header('Allow: GET, HEAD');
        render('message', ['heading' => 'ไม่รองรับคำขอนี้', 'body' => 'กรุณากลับไปหน้าแรกแล้วลองอีกครั้ง'], 405);
    } elseif ($path === '/') {
        $menu = new MenuRepository(Database::connection());
        $cartItems = $menu->findMany(Cart::itemIds());
        render('home', [
            'title' => 'Marchkichi | รสชาติญี่ปุ่นที่คุณคิดถึง',
            'active' => 'home',
            'categories' => $menu->categories(),
            'recommended' => $menu->recommended(),
            'freeDelivery' => free_delivery(Cart::subtotal($cartItems)),
        ]);
    } elseif ($path === '/menu') {
        require "$root/src/Handlers/menu.php";
    } elseif (preg_match('#^/menu/([a-z0-9-]+)$#D', $path, $match) === 1) {
        $slug = $match[1];
        require "$root/src/Handlers/dish.php";
    } elseif ($path === '/orders' || $path === '/track') {
        require "$root/src/Handlers/order-list.php";
    } elseif ($path === '/cart') {
        require "$root/src/Handlers/cart.php";
    } elseif ($path === '/privacy') {
        render('legal/privacy', ['title' => 'นโยบายความเป็นส่วนตัว | Marchkichi']);
    } elseif ($path === '/terms') {
        render('legal/terms', ['title' => 'เงื่อนไขการใช้งาน | Marchkichi']);
    } else {
        render('message', [
            'title' => 'ไม่พบหน้านี้ | Marchkichi',
            'heading' => 'ไม่พบหน้าที่คุณเปิด',
            'body' => 'ลิงก์อาจเปลี่ยนไปแล้ว ลองเลือกดูจากหน้าเมนูอาหาร',
        ], 404);
    }
} catch (Throwable $error) {
    error_log((string) $error);
    $failed = [
        '/login' => ['เข้าสู่ระบบไม่ได้ในขณะนี้', '/login'],
        '/register' => ['สมัครสมาชิกไม่ได้ในขณะนี้', '/register'],
        '/account' => ['โหลดข้อมูลบัญชีไม่สำเร็จ', '/account'],
        '/addresses' => ['โหลดที่อยู่จัดส่งไม่สำเร็จ', '/addresses'],
        '/cart' => ['โหลดตะกร้าไม่สำเร็จ', '/cart'],
        '/cart/update' => ['แก้ไขตะกร้าไม่สำเร็จ', '/cart'],
        '/checkout' => ['ชำระเงินไม่ได้ในขณะนี้', '/checkout'],
        '/track' => ['โหลดออเดอร์ไม่สำเร็จ', '/track'],
    ][$path] ?? match (true) {
        str_starts_with($path, '/admin') => ['โหลดหน้าหลังบ้านไม่สำเร็จ', '/admin'],
        str_starts_with($path, '/orders') => ['โหลดออเดอร์ไม่สำเร็จ', '/orders'],
        default => ['โหลดเมนูไม่สำเร็จ', '/menu'],
    };
    render('message', [
        'title' => 'โหลดข้อมูลไม่สำเร็จ | Marchkichi',
        'icon' => 'circle-alert',
        'heading' => $failed[0],
        'body' => 'ระบบขัดข้องชั่วคราว กรุณาลองอีกครั้ง',
        'actionLabel' => 'ลองอีกครั้ง',
        'actionUrl' => $method === 'GET' ? ($_SERVER['REQUEST_URI'] ?? '/') : $failed[1],
    ], 500);
}
