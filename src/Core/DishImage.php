<?php

declare(strict_types=1);

/** Lists existing dish images and safely converts uploaded photos to 1000px + resized WebP copies. */
final class DishImage
{
    private const MAX_BYTES = 5 * 1024 * 1024;
    private const MAX_DIMENSION = 6000;
    private const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];

    public static function directory(): string
    {
        return dirname(__DIR__, 2) . '/public/assets/images/dishes';
    }

    /** @return list<string> Main .webp filenames in dishes/ (excluding -320/-640 variants). */
    public static function listExisting(): array
    {
        $files = [];
        foreach (glob(self::directory() . '/*.webp') ?: [] as $path) {
            $base = basename($path, '.webp');
            if (preg_match('/-\d+$/', $base) === 1) {
                continue;
            }
            $files[] = "$base.webp";
        }
        sort($files);

        return $files;
    }

    public static function exists(string $filename): bool
    {
        return in_array($filename, self::listExisting(), true);
    }

    /**
     * Validates and saves an uploaded image as dishes/{slug}.webp plus DISH_WIDTHS copies.
     *
     * @param array<string, mixed> $file Entry from $_FILES.
     * @return array{filename: ?string, error: ?string}
     */
    public static function saveUpload(array $file, string $slug): array
    {
        $errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($errorCode !== UPLOAD_ERR_OK) {
            return ['filename' => null, 'error' => 'อัปโหลดรูปภาพไม่สำเร็จ กรุณาลองใหม่อีกครั้ง'];
        }
        $tmp = is_string($file['tmp_name'] ?? null) ? $file['tmp_name'] : '';
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            return ['filename' => null, 'error' => 'ไม่พบไฟล์รูปภาพที่อัปโหลด'];
        }
        if ((int) ($file['size'] ?? 0) > self::MAX_BYTES) {
            return ['filename' => null, 'error' => 'ไฟล์รูปภาพต้องมีขนาดไม่เกิน 5 MB'];
        }
        if (!extension_loaded('gd') || !function_exists('imagewebp')) {
            return ['filename' => null, 'error' => 'เซิร์ฟเวอร์ยังไม่รองรับการแปลงรูป WebP (PHP GD) กรุณาเลือกรูปที่มีอยู่แล้วแทน'];
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp) ?: '';
        if (!in_array($mime, self::ALLOWED_MIME, true)) {
            return ['filename' => null, 'error' => 'รองรับเฉพาะไฟล์ภาพ JPG, PNG หรือ WebP เท่านั้น'];
        }
        $info = @getimagesize($tmp);
        if ($info === false || $info[0] <= 0 || $info[1] <= 0 || $info[0] > self::MAX_DIMENSION || $info[1] > self::MAX_DIMENSION) {
            return ['filename' => null, 'error' => 'ขนาดภาพไม่ถูกต้อง (ต้องไม่เกิน 6000 × 6000 พิกเซล)'];
        }

        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($tmp),
            'image/png' => @imagecreatefrompng($tmp),
            'image/webp' => @imagecreatefromwebp($tmp),
            default => false,
        };
        if ($source === false) {
            return ['filename' => null, 'error' => 'อ่านไฟล์รูปภาพไม่ได้ กรุณาใช้ไฟล์ภาพอื่น'];
        }

        try {
            $width = imagesx($source);
            $height = imagesy($source);
            $side = min($width, $height);
            $srcX = (int) floor(($width - $side) / 2);
            $srcY = (int) floor(($height - $side) / 2);

            $square = imagecreatetruecolor(1000, 1000);
            imagealphablending($square, false);
            imagesavealpha($square, true);
            $transparent = imagecolorallocatealpha($square, 0, 0, 0, 127);
            imagefilledrectangle($square, 0, 0, 1000, 1000, $transparent);
            imagecopyresampled($square, $source, 0, 0, $srcX, $srcY, 1000, 1000, $side, $side);

            $dir = self::directory();
            $safeSlug = preg_replace('/[^a-z0-9-]+/', '-', strtolower($slug)) ?: 'dish';
            $filename = "$safeSlug.webp";
            $saved = imagewebp($square, "$dir/$filename", 82);
            if (!$saved) {
                imagedestroy($square);

                return ['filename' => null, 'error' => 'บันทึกรูปภาพไม่สำเร็จ ตรวจสอบสิทธิ์เขียนโฟลเดอร์ dishes/'];
            }

            foreach (DISH_WIDTHS as $copyWidth) {
                $copy = imagecreatetruecolor($copyWidth, $copyWidth);
                imagealphablending($copy, false);
                imagesavealpha($copy, true);
                imagefilledrectangle($copy, 0, 0, $copyWidth, $copyWidth, imagecolorallocatealpha($copy, 0, 0, 0, 127));
                imagecopyresampled($copy, $square, 0, 0, 0, 0, $copyWidth, $copyWidth, 1000, 1000);
                imagewebp($copy, "$dir/$safeSlug-$copyWidth.webp", 80);
                imagedestroy($copy);
            }
            imagedestroy($square);

            return ['filename' => $filename, 'error' => null];
        } finally {
            imagedestroy($source);
        }
    }
}
