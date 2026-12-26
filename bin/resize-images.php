<?php

declare(strict_types=1);

/**
 * Creates smaller copies of the photos (e.g. hero-960.webp from hero.webp) for srcset.
 * Run again after replacing a photo. Usage: php bin/resize-images.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/src/Core/helpers.php';

$root = dirname(__DIR__) . '/public/assets/images';
$photos = [
    'brand/login' => LOGIN_WIDTHS,
    'brand/about' => ABOUT_WIDTHS,
];

foreach (['dishes' => DISH_WIDTHS, 'hero' => HERO_WIDTHS] as $dir => $widths) {
    foreach (glob("$root/$dir/*.webp") as $file) {
        $name = basename($file, '.webp');
        // Skip previously generated resized copies such as miso-ramen-320.webp.
        if (preg_match('/-\d+$/', $name) === 1) {
            continue;
        }
        $photos["$dir/$name"] = $widths;
    }
}

foreach ($photos as $path => $widths) {
    $source = imagecreatefromwebp("$root/$path.webp");
    foreach ($widths as $width) {
        $copy = imagecreatetruecolor($width, (int) round($width * imagesy($source) / imagesx($source)));
        // Dish photos have a transparent background.
        imagealphablending($copy, false);
        imagesavealpha($copy, true);
        imagecopyresampled($copy, $source, 0, 0, 0, 0, imagesx($copy), imagesy($copy), imagesx($source), imagesy($source));
        imagewebp($copy, "$root/$path-$width.webp", 80);
    }
}

echo count($photos) . " photos resized.\n";
