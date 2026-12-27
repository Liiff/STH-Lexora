<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Abstraksi penyimpanan gambar konten.
 *
 * Lokal: disk "uploads" (public/uploads) agar langsung dapat diakses tanpa symlink.
 * Produksi: arahkan IMAGE_DISK=s3 dengan kredensial Supabase Storage (S3 compatible).
 */
class ImageStorage
{
    public static function diskName(): string
    {
        return (string) config('filesystems.image_disk', 'uploads');
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store(trim($directory, '/'), ['disk' => self::diskName()]);
    }

    public static function delete(?string $path): void
    {
        if (! self::isManaged($path)) {
            return;
        }

        try {
            Storage::disk(self::diskName())->delete($path);
        } catch (\Throwable) {
            // Kegagalan penghapusan berkas tidak boleh menggagalkan operasi data.
        }
    }

    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (blank($path)) {
            return $fallback;
        }

        if (! self::isManaged($path)) {
            return $path;
        }

        try {
            return Storage::disk(self::diskName())->url($path);
        } catch (\Throwable) {
            return $fallback ?? $path;
        }
    }

    /**
     * Path yang dikelola aplikasi (hasil unggahan), bukan aset bawaan di public/images.
     */
    public static function isManaged(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        return ! Str::startsWith($path, ['images/', 'uploads/', 'http://', 'https://', '/']);
    }
}
