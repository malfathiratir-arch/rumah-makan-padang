<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Simpan & kompresi gambar hidangan menjadi WebP (atau JPG fallback) maksimal lebar 1200px.
     */
    public function storeMenuImage(UploadedFile $file, ?string $oldPath = null): string
    {
        if ($oldPath && str_starts_with($oldPath, 'menu/')) {
            Storage::disk('public')->delete($oldPath);
        }

        $filename = 'menu/'.Str::uuid()->toString();

        if (! extension_loaded('gd')) {
            return $file->store('menu', 'public');
        }

        $raw = @file_get_contents($file->getRealPath());
        if ($raw === false) {
            return $file->store('menu', 'public');
        }

        $source = @imagecreatefromstring($raw);
        if (! $source) {
            return $file->store('menu', 'public');
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);
        $maxWidth = 1200;

        if ($origWidth > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($origHeight / $origWidth) * $newWidth);
        } else {
            $newWidth = $origWidth;
            $newHeight = $origHeight;
        }

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

        Storage::disk('public')->makeDirectory('menu');

        if (function_exists('imagewebp')) {
            $relative = $filename.'.webp';
            $fullPath = Storage::disk('public')->path($relative);
            imagewebp($canvas, $fullPath, 82);
        } else {
            $relative = $filename.'.jpg';
            $fullPath = Storage::disk('public')->path($relative);
            imagejpeg($canvas, $fullPath, 84);
        }

        imagedestroy($source);
        imagedestroy($canvas);

        return $relative;
    }

    public function deleteMenuImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'menu/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
