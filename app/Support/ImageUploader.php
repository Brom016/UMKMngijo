<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploader
{
    /**
     * ponytail: saves as-is (no resizing / WebP conversion).
     * Ceiling: source images served at upload size; admins keep them lean.
     * Upgrade: add intervention/image + resize job when LCP starts suffering.
     */
    public static function store(UploadedFile $file, string $dir): string
    {
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $ext = strtolower($file->getClientOriginalExtension());
        $filename = Str::limit($name, 60, '').'-'.Str::random(8).'.'.$ext;

        return $file->storeAs($dir, $filename, 'public');
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
