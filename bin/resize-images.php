<?php

declare(strict_types=1);

/**
 * Creates smaller copies of the photos (hero-800.webp from hero.webp) for srcset.
 * Run again after replacing a photo. Usage: php bin/resize-images.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/src/helpers.php';

$folder = dirname(__DIR__) . '/public/assets/images';
$photos = ['login' => LOGIN_WIDTHS];
foreach (glob("$folder/*.webp") as $file) {
    $name = basename($file, '.webp');
    // Dish photos are 1000px squares; category thumbnails and the smaller copies are skipped.
    [$width, $height] = getimagesize($file);
    if ($width === $height && $width === 1000 && !str_starts_with($name, 'cat-')) {
        $photos[$name] = DISH_WIDTHS;
    } elseif ($width === 1920) { // The hero slides.
        $photos[$name] = HERO_WIDTHS;
    }
}

foreach ($photos as $name => $widths) {
    $source = imagecreatefromwebp("$folder/$name.webp");
    foreach ($widths as $width) {
        $copy = imagecreatetruecolor($width, (int) round($width * imagesy($source) / imagesx($source)));
        // Dish photos have a transparent background.
        imagealphablending($copy, false);
        imagesavealpha($copy, true);
        imagecopyresampled($copy, $source, 0, 0, 0, 0, imagesx($copy), imagesy($copy), imagesx($source), imagesy($source));
        imagewebp($copy, "$folder/$name-$width.webp", 80);
    }
}

echo count($photos) . " photos resized.\n";
