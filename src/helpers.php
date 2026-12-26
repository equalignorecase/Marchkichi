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
    require dirname(__DIR__) . "/views/$name.php";
}

/** Renders a page inside the shared layout. */
function render(string $page, array $data = [], int $status = 200): void
{
    ob_start();
    try {
        view($page, $data);
        $content = (string) ob_get_contents();
    } finally {
        ob_end_clean();
    }
    http_response_code($status);
    view('layout', $data + ['content' => $content, 'title' => 'Marchkichi', 'active' => '']);
}

function asset(string $path): string
{
    $file = dirname(__DIR__) . "/public/assets/$path";

    return "/assets/$path" . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/** Widths of the smaller copies made by bin/resize-images.php. */
const DISH_WIDTHS = [320, 640];
const HERO_WIDTHS = [560, 960, 1440];
const LOGIN_WIDTHS = [800];

/** srcset value for a photo and its smaller copies. Copies that do not exist yet are left out. */
function srcset(string $image, int $fullWidth, array $widths): string
{
    $sources = [];
    foreach ($widths as $width) {
        $copy = 'images/' . str_replace('.webp', "-$width.webp", $image);
        if (is_file(dirname(__DIR__) . "/public/assets/$copy")) {
            $sources[] = asset($copy) . " {$width}w";
        }
    }
    $sources[] = asset("images/$image") . " {$fullWidth}w";

    return implode(', ', $sources);
}

/** Lucide outline icon, coloured by the surrounding text colour. */
function icon(string $name, string $class = 'size-5'): string
{
    $svg = (string) file_get_contents(dirname(__DIR__) . "/resources/icons/$name.svg");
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

    return $details ??= require dirname(__DIR__) . '/config/restaurant.php';
}

function delivery_fee(float $subtotal): float
{
    $shop = restaurant();

    return $subtotal > 0 && $subtotal < $shop['free_delivery_from'] ? (float) $shop['delivery_fee'] : 0.0;
}

/** @return array{subtotal: string, progress: float, message: string} How close the cart is to free delivery. */
function free_delivery(float $subtotal): array
{
    $from = (float) restaurant()['free_delivery_from'];

    return [
        'subtotal' => baht($subtotal),
        'progress' => round(min(1, $subtotal / $from), 3),
        'message' => match (true) {
            $subtotal <= 0 => 'เริ่มสั่งเลย ครบ ' . baht($from) . ' ส่งฟรี',
            $subtotal < $from => 'สั่งอีก ' . baht($from - $subtotal) . ' ส่งฟรี',
            default => 'ออเดอร์นี้ส่งฟรีแล้ว',
        },
    ];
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
