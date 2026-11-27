<?php

namespace App\Support;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class PublicMedia
{
    /**
     * Paths shipped in {@code public/images/...} (not on the storage disk).
     */
    public static function isBundledAsset(?string $path): bool
    {
        return filled($path)
            && str_starts_with($path, 'images/')
            && is_file(public_path($path));
    }

    public static function url(?string $path): ?string
    {
        if (blank($path) || $path === 'document') {
            return null;
        }

        if (filter_var($path, FILTER_VALIDATE_URL) !== false) {
            return $path;
        }

        if (self::isBundledAsset($path)) {
            return asset($path);
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($path);
    }

    /**
     * @return array{name: string, size: int, type: string, url: string}|null
     */
    public static function uploadedFileMeta(string $path): ?array
    {
        if (! self::isBundledAsset($path)) {
            return null;
        }

        $absolute = public_path($path);

        return [
            'name' => basename($path),
            'size' => (int) filesize($absolute),
            'type' => mime_content_type($absolute) ?: 'image/jpeg',
            'url' => asset($path),
        ];
    }
}
