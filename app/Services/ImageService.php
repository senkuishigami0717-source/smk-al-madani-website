<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Cache hasil deteksi latar gelap per request agar tidak membaca file berulang.
     *
     * @var array<string, bool>
     */
    private static array $darkBackgroundMemo = [];

    /**
     * Deteksi apakah gambar berlatar gelap polos (mis. logo JPG berlatar hitam).
     */
    public function hasDarkBackground(?string $path): bool
    {
        if (blank($path) || ! Str::startsWith($path, 'uploads/')) {
            return false;
        }

        $fullPath = public_path($path);

        if (! is_file($fullPath)) {
            return false;
        }

        $memoKey = $path.'|'.(@filemtime($fullPath) ?: 0);

        if (array_key_exists($memoKey, self::$darkBackgroundMemo)) {
            return self::$darkBackgroundMemo[$memoKey];
        }

        $result = Cache::remember(
            'ekskul.logo.gelap.'.md5($memoKey),
            86400,
            fn () => $this->detectDarkBackground($fullPath)
        );

        return self::$darkBackgroundMemo[$memoKey] = (bool) $result;
    }

    private function detectDarkBackground(string $fullPath): bool
    {
        $contents = @file_get_contents($fullPath);

        if ($contents === false) {
            return false;
        }

        $image = @imagecreatefromstring($contents);

        if ($image === false) {
            return false;
        }

        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        $width = imagesx($image);
        $height = imagesy($image);

        if ($width < 8 || $height < 8) {
            imagedestroy($image);

            return false;
        }

        $total = 0;
        $dark = 0;

        $sample = function (int $x, int $y) use ($image, &$total, &$dark): void {
            $color = imagecolorat($image, $x, $y);
            $alpha = ($color >> 24) & 0x7F;
            $total++;

            if ($alpha >= 64) {
                return;
            }

            $red = ($color >> 16) & 0xFF;
            $green = ($color >> 8) & 0xFF;
            $blue = $color & 0xFF;

            if (max($red, $green, $blue) <= 55) {
                $dark++;
            }
        };

        for ($x = 0; $x < $width; $x++) {
            $sample($x, 0);
            $sample($x, $height - 1);
        }

        for ($y = 1; $y < $height - 1; $y++) {
            $sample(0, $y);
            $sample($width - 1, $y);
        }

        imagedestroy($image);

        return $total > 0 && ($dark / $total) >= 0.85;
    }

    /**
     * Store an uploaded image in public/uploads, resizing and compressing it.
     */
    public function store(UploadedFile $file, string $folder = 'uploads'): string
    {
        $folder = trim($folder, '/');
        $directory = public_path($folder);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $mime = $file->getMimeType() ?: '';
        $extension = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => 'jpg',
        };

        $name = Str::uuid()->toString().'.'.$extension;
        $destination = $directory.DIRECTORY_SEPARATOR.$name;

        $source = @imagecreatefromstring(file_get_contents($file->getRealPath()));

        if ($source === false) {
            $file->move($directory, $name);

            return $folder.'/'.$name;
        }

        [$width, $height] = [imagesx($source), imagesy($source)];
        $max = 1400;

        if ($width > $max || $height > $max) {
            $ratio = min($max / $width, $max / $height);
            $newWidth = max(1, (int) round($width * $ratio));
            $newHeight = max(1, (int) round($height * $ratio));
            $canvas = imagecreatetruecolor($newWidth, $newHeight);

            if ($extension === 'png') {
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
                imagefilledrectangle($canvas, 0, 0, $newWidth, $newHeight, $transparent);
            }

            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        } else {
            $canvas = $source;
        }

        match ($extension) {
            'png' => imagepng($canvas, $destination, 7),
            'webp' => imagewebp($canvas, $destination, 82),
            'gif' => imagegif($canvas, $destination),
            default => imagejpeg($canvas, $destination, 82),
        };

        if ($canvas !== $source) {
            imagedestroy($source);
        }
        imagedestroy($canvas);

        return $folder.'/'.$name;
    }

    public function delete(?string $path): void
    {
        if (blank($path) || ! Str::startsWith($path, 'uploads/')) {
            return;
        }

        $full = public_path($path);

        if (is_file($full)) {
            @unlink($full);
        }
    }
}
