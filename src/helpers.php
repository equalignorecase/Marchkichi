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

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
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
