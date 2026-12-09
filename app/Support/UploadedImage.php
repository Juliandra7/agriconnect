<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

final class UploadedImage
{
    public static function store(UploadedFile $file): string
    {
        $path = $file->store('uploads', self::diskName());

        if ($path === false) {
            throw new RuntimeException('The uploaded image could not be stored.');
        }

        return $path;
    }

    public static function url(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        $path = self::normalizePath($path);
        $disk = Storage::disk(self::diskName());

        if (config('filesystems.disks.' . self::diskName() . '.driver') !== 'local') {
            return $disk->url($path);
        }

        if ($disk->exists($path)) {
            return $disk->url($path);
        }

        if (self::isSafeLegacyPath($path) && File::isFile(public_path($path))) {
            return asset($path);
        }

        return $disk->url($path);
    }

    public static function delete(?string $path): void
    {
        if (!$path || preg_match('/^https?:\/\//i', $path)) {
            return;
        }

        $path = self::normalizePath($path);
        $disk = Storage::disk(self::diskName());

        if ($disk->exists($path)) {
            if (!$disk->delete($path)) {
                throw new RuntimeException('The uploaded image could not be deleted.');
            }

            return;
        }

        if (self::isSafeLegacyPath($path) && File::isFile(public_path($path)) && !File::delete(public_path($path))) {
            throw new RuntimeException('The legacy uploaded image could not be deleted.');
        }
    }

    private static function diskName(): string
    {
        $disk = config('filesystems.default', 'public');

        return $disk === 'local' ? 'public' : $disk;
    }

    private static function normalizePath(string $path): string
    {
        $path = ltrim($path, '/');

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        return str_contains($path, '/') ? $path : 'uploads/' . $path;
    }

    private static function isSafeLegacyPath(string $path): bool
    {
        return str_starts_with($path, 'uploads/')
            && !str_contains($path, '..')
            && !str_contains($path, '\\');
    }
}
