<?php

declare(strict_types=1);

// Query values can arrive as arrays (?q[]=x), so only strings are accepted.
$input = static fn (string $key): string => is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';

$menu = new MenuRepository(Database::connection());
$categories = $menu->categories();
$keyword = mb_substr(mb_scrub($input('q'), 'UTF-8'), 0, 100);
$sort = isset(MenuRepository::SORTS[$input('sort')]) ? $input('sort') : 'recommended';

$category = null;
foreach ($categories as $row) {
    if ($row['slug'] === $input('category')) {
        $category = $row;
    }
}

render('menu', [
    'title' => 'เมนูอาหาร | Marchkichi',
    'active' => 'menu',
    'categories' => $categories,
    'category' => $category,
    'keyword' => $keyword,
    'sort' => $sort,
    'items' => $menu->search($keyword, $category['slug'] ?? null, $sort),
]);
