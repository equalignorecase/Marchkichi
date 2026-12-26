<?php

declare(strict_types=1);

function e(string|int|float $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Includes a template from views/ with its own variables. */
function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require dirname(__DIR__, 2) . "/views/$name.php";
}

/** Renders a page inside the shared layout. */
function render(string $page, array $data = [], int $status = 200): void
{
    ob_start();
    try {
        view("pages/$page", $data);
        $content = (string) ob_get_contents();
    } finally {
        ob_end_clean();
    }
    http_response_code($status);
    view('layouts/main', $data + ['content' => $content, 'title' => 'Marchkichi', 'active' => '']);
}

/** Renders an admin page inside the admin layout. */
function render_admin(string $page, array $data = [], int $status = 200): void
{
    ob_start();
    try {
        view("pages/admin/$page", $data);
        $content = (string) ob_get_contents();
    } finally {
        ob_end_clean();
    }
    http_response_code($status);
    view('layouts/admin', $data + ['content' => $content, 'title' => 'หลังบ้าน | Marchkichi', 'active' => '']);
}

function asset(string $path): string
{
    $file = dirname(__DIR__, 2) . "/public/assets/$path";

    return "/assets/$path" . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/** Widths of the smaller copies made by bin/resize-images.php. */
const DISH_WIDTHS = [320, 640];
const HERO_WIDTHS = [560, 960, 1440];
const LOGIN_WIDTHS = [800];
const ABOUT_WIDTHS = [640, 1080];

/** srcset value for a photo and its smaller copies. Copies that do not exist yet are left out. */
function srcset(string $image, int $fullWidth, array $widths): string
{
    $sources = [];
    foreach ($widths as $width) {
        $copy = 'images/' . str_replace('.webp', "-$width.webp", $image);
        if (is_file(dirname(__DIR__, 2) . "/public/assets/$copy")) {
            $sources[] = asset($copy) . " {$width}w";
        }
    }
    $sources[] = asset("images/$image") . " {$fullWidth}w";

    return implode(', ', $sources);
}

/** Lucide outline icon, coloured by the surrounding text colour. */
function icon(string $name, string $class = 'size-5'): string
{
    $svg = (string) file_get_contents(dirname(__DIR__, 2) . "/resources/icons/$name.svg");
    $svg = preg_replace('/\sclass="[^"]*"/', ' class="' . e("shrink-0 $class") . '" aria-hidden="true"', $svg, 1);

    return str_replace('stroke-width="2"', 'stroke-width="1.5"', $svg);
}

function baht(string|float $price): string
{
    $price = (float) $price;

    return '฿' . number_format($price, floor($price) === $price ? 0 : 2);
}

/** @return array<string, mixed> Details from config/restaurant.php. */
function restaurant(): array
{
    static $details;

    return $details ??= require dirname(__DIR__, 2) . '/config/restaurant.php';
}

function delivery_fee(float $subtotal): float
{
    $shop = restaurant();

    return $subtotal > 0 && $subtotal < $shop['free_delivery_from'] ? (float) $shop['delivery_fee'] : 0.0;
}

/** @return array{subtotal: string, progress: float, message: string, next: array{url: string, label: string}} How close the cart is to free delivery, and where to go next. */
function free_delivery(float $subtotal): array
{
    $from = (float) restaurant()['free_delivery_from'];

    return [
        'subtotal' => baht($subtotal),
        'progress' => round(min(1, $subtotal / $from), 3),
        'message' => match (true) {
            $subtotal <= 0 => 'เริ่มจากจานเล็กก็ได้',
            $subtotal < $from => 'สั่งอีก ' . baht($from - $subtotal) . ' ส่งฟรี',
            default => 'ออเดอร์นี้ส่งฟรีแล้ว',
        },
        'next' => $subtotal > 0 ? ['url' => '/cart', 'label' => 'ดูตะกร้า'] : ['url' => '/menu', 'label' => 'เลือกเมนู'],
    ];
}

/** Submitted text without surrounding spaces or invalid bytes, cut to a maximum length. */
function post_text(string $key, int $maxLength): string
{
    $value = is_string($_POST[$key] ?? null) ? $_POST[$key] : '';

    return mb_substr(trim(mb_scrub($value, 'UTF-8')), 0, $maxLength);
}

/** Thai numbers: 08x-xxx-xxxx, 02-xxx-xxxx, or the same starting with +66. Returns digits only, or null when not valid. */
function thai_phone(string $value): ?string
{
    $phone = preg_replace('/^\+66(?:\(?0\)?)?/', '0', (string) preg_replace('/[\s.\-]+/', '', $value));

    return preg_match('/^0(?:[689]\d{8}|[2-57]\d{7})$/D', (string) $phone) === 1 ? $phone : null;
}

/** Time in Thailand, such as "18:05 น.". */
function thai_time(int $timestamp): string
{
    return (new DateTimeImmutable("@$timestamp"))->setTimezone(new DateTimeZone('Asia/Bangkok'))->format('H:i') . ' น.';
}

/** Date and time in Thailand with a Buddhist year, such as "26 ธ.ค. 2569 18:05 น.". */
function thai_datetime(int $timestamp): string
{
    $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    $date = (new DateTimeImmutable("@$timestamp"))->setTimezone(new DateTimeZone('Asia/Bangkok'));

    return $date->format('j') . ' ' . $months[(int) $date->format('n') - 1] . ' ' . ((int) $date->format('Y') + 543) . ' ' . thai_time($timestamp);
}

/** Stores a one-time toast message in the session. $type: 'ok', 'error', or 'info'. */
function flash(string $type, string $message, ?array $action = null): void
{
    $_SESSION['flash'] = [
        'type' => in_array($type, ['ok', 'error', 'info'], true) ? $type : 'info',
        'ok' => $type !== 'error',
        'message' => $message,
        'action' => $action,
    ];
}

/** The logged in customer. A guest is sent to the login page and brought back afterwards, and gets null. */
function customer_or_login(string $returnTo): ?array
{
    $user = Auth::user();
    if ($user === null) {
        flash('info', 'กรุณาเข้าสู่ระบบก่อนดำเนินการต่อ');
        header('Location: ' . auth_url('/login', $returnTo), true, 303);
    }

    return $user;
}

/** Ensures the signed-in user is an admin; redirects guests to /admin/login and renders 403 for customers. */
function admin_or_redirect(PDO $pdo, string $returnTo): ?array
{
    $user = Auth::user();
    if ($user === null) {
        flash('info', 'กรุณาเข้าสู่ระบบด้วยบัญชีแอดมิน');
        header('Location: ' . auth_url('/admin/login', $returnTo), true, 303);

        return null;
    }

    $admin = (new Auth($pdo))->verifyAdmin((int) $user['id']);
    if ($admin === null) {
        if (Auth::user() === null) {
            flash('info', 'กรุณาเข้าสู่ระบบด้วยบัญชีแอดมิน');
            header('Location: ' . auth_url('/admin/login', $returnTo), true, 303);
        } else {
            render('admin/forbidden', ['title' => 'ไม่มีสิทธิ์เข้าถึง | Marchkichi'], 403);
        }

        return null;
    }

    return $admin;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_valid(): bool
{
    $token = $_POST['csrf'] ?? '';

    return is_string($token) && hash_equals(csrf_token(), $token);
}

/**
 * Returns the value only when it is a path on this site, so a link or form cannot redirect elsewhere.
 * Control characters are refused because browsers drop them, which can turn "/<tab>/host" into "//host".
 */
function local_path(mixed $value, string $default): string
{
    return is_string($value) && preg_match('~^/(?![/\\\\])[^\x00-\x1F\x7F]*$~D', $value) === 1 ? $value : $default;
}

/** Login or registration URL that brings the customer back to the page they came from. */
function auth_url(string $page, string $returnTo): string
{
    return $page . ($returnTo === '/' ? '' : '?' . http_build_query(['return_to' => $returnTo]));
}

/** Menu URL without default or empty parameters. */
function menu_url(array $params = []): string
{
    if (($params['sort'] ?? '') === 'recommended') {
        unset($params['sort']);
    }
    $query = http_build_query(array_filter($params, static fn ($value) => $value !== null && $value !== ''));

    return '/menu' . ($query === '' ? '' : "?$query");
}
