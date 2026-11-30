<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUpload
{
    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public');
    }

    public static function replace(?string $existingPath, ?UploadedFile $file, string $directory): ?string
    {
        if ($file === null) {
            return $existingPath;
        }

        self::delete($existingPath);

        return self::store($file, $directory);
    }

    public static function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
