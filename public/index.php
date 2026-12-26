<?php

declare(strict_types=1);

$root = dirname(__DIR__);
require "$root/src/helpers.php";
require "$root/src/Database.php";
require "$root/src/MenuRepository.php";
require "$root/src/Cart.php";
require "$root/src/Auth.php";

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

// Pages that are linked from the design but have not been designed yet.
$upcoming = [
    '/track' => 'ติดตามออเดอร์',
    '/cart' => 'ตะกร้าสินค้า',
    '/register' => 'สมัครสมาชิก',
    '/account' => 'บัญชีของฉัน',
    '/addresses' => 'ที่อยู่จัดส่ง',
    '/orders' => 'ประวัติการสั่งอาหาร',
    '/privacy' => 'นโยบายความเป็นส่วนตัว',
    '/terms' => 'เงื่อนไขการใช้งาน',
];

try {
    if ($path === '/cart/items') {
        require "$root/src/add-to-cart.php";
    } elseif ($path === '/login' && in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        require "$root/src/login-page.php";
    } elseif ($path === '/logout' && $method === 'POST') {
        if (csrf_valid()) {
            Auth::logout();
            $_SESSION['flash'] = ['ok' => true, 'message' => 'ออกจากระบบแล้ว'];
        }
        header('Location: /', true, 303);
    } elseif ($method !== 'GET' && $method !== 'HEAD') {
        header('Allow: GET, HEAD');
        render('message', ['heading' => 'ไม่รองรับคำขอนี้', 'body' => 'กรุณากลับไปหน้าแรกแล้วลองอีกครั้ง'], 405);
    } elseif ($path === '/') {
        $menu = new MenuRepository(Database::connection());
        render('home', [
            'title' => 'Marchkichi | รสชาติญี่ปุ่นที่คุณคิดถึง',
            'active' => 'home',
            'categories' => $menu->categories(),
            'recommended' => $menu->recommended(),
            'popular' => $menu->popular(),
        ]);
    } elseif ($path === '/menu') {
        require "$root/src/menu-page.php";
    } elseif (isset($upcoming[$path])) {
        render('message', [
            'title' => $upcoming[$path] . ' | Marchkichi',
            'active' => $path === '/track' ? 'track' : '',
            'heading' => $upcoming[$path],
            'body' => 'หน้านี้กำลังจัดทำ ระหว่างนี้เลือกดูเมนูอาหารได้ตามปกติ',
        ]);
    } else {
        render('message', [
            'title' => 'ไม่พบหน้านี้ | Marchkichi',
            'heading' => 'ไม่พบหน้าที่คุณเปิด',
            'body' => 'ลิงก์อาจเปลี่ยนไปแล้ว ลองเลือกดูจากหน้าเมนูอาหาร',
        ], 404);
    }
} catch (Throwable $error) {
    error_log((string) $error);
    render('message', [
        'title' => 'โหลดข้อมูลไม่สำเร็จ | Marchkichi',
        'icon' => 'circle-alert',
        'heading' => $path === '/login' ? 'เข้าสู่ระบบไม่ได้ในขณะนี้' : 'โหลดเมนูไม่สำเร็จ',
        'body' => 'ระบบขัดข้องชั่วคราว กรุณาลองอีกครั้ง',
        'actionLabel' => 'ลองอีกครั้ง',
        'actionUrl' => $method === 'GET' ? ($_SERVER['REQUEST_URI'] ?? '/') : ($path === '/login' ? '/login' : '/menu'),
    ], 500);
}
