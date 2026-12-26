<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Store and optionally resize an uploaded image.
     * Accepts only jpeg/png/webp. Max 5 MB.
     */
    public function store(UploadedFile $file, string $folder = 'products', int $maxWidth = 1600): string
    {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file->getMimeType(), $allowed)) {
            throw new \InvalidArgumentException('Invalid image type. Only JPEG, PNG, WebP allowed.');
        }

        if ($file->getSize() > 5 * 1024 * 1024) {
            throw new \InvalidArgumentException('Image too large (max 5 MB).');
        }

        $filename = Str::uuid() . '.' . $file->extension();
        $path = $folder . '/' . $filename;

        // Simple store – Intervention Image can be used later for resize
        Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
