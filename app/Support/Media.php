<?php

namespace App\Support;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Satu pintu untuk foto yang diunggah dari admin dan tampil di landing page.
 *
 * Disk diatur lewat MEDIA_DISK (default "public"). Untuk pindah ke Cloudinary,
 * pasang disk Cloudinary lalu ganti MEDIA_DISK tanpa mengubah controller.
 */
class Media
{
    public const IMAGE_RULE = 'image|mimes:jpeg,jpg,png,webp|max:4096';

    public static function disk(): FilesystemAdapter
    {
        return Storage::disk(self::diskName());
    }

    public static function diskName(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    /**
     * Simpan file unggahan ke folder tertentu dan kembalikan path untuk database.
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        return $file->store(trim($folder, '/'), self::diskName());
    }

    /**
     * Ganti foto lama dengan unggahan baru (foto lama dihapus).
     */
    public static function replace(?string $oldPath, UploadedFile $file, string $folder): string
    {
        self::delete($oldPath);

        return self::store($file, $folder);
    }

    /**
     * Tangani field foto dari form admin: unggahan baru mengganti foto lama,
     * centang "remove_{field}" menghapusnya, selain itu foto lama dipertahankan.
     */
    public static function fromRequest(Request $request, string $field, ?string $current, string $folder): ?string
    {
        if ($request->hasFile($field)) {
            return self::replace($current, $request->file($field), $folder);
        }

        if ($request->boolean('remove_' . $field)) {
            self::delete($current);

            return null;
        }

        return $current;
    }

    public static function delete(?string $path): void
    {
        $path = self::normalize($path);

        if ($path === null) {
            return;
        }

        try {
            $disk = self::disk();
            if ($disk->exists($path)) {
                $disk->delete($path);
            }
        } catch (Throwable) {
            // File yang sudah hilang tidak perlu menggagalkan penyimpanan data.
        }
    }

    /**
     * URL publik untuk path foto dari CMS, atau null bila belum ada fotonya.
     */
    public static function url(?string $path): ?string
    {
        $raw = trim((string) $path);

        if ($raw === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $raw)) {
            return $raw;
        }

        $path = self::normalize($raw);

        try {
            $disk = self::disk();

            // Disk lokal: jangan tampilkan gambar rusak bila filenya hilang.
            if (self::diskName() === 'public' && ! $disk->exists($path)) {
                return null;
            }

            return $disk->url($path);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Data lama menyimpan "storage/folder/file.jpg"; disk cukup "folder/file.jpg".
     */
    public static function normalize(?string $path): ?string
    {
        $path = ltrim(trim((string) $path), '/');

        if ($path === '' || preg_match('#^https?://#i', $path)) {
            return null;
        }

        return preg_replace('#^storage/#', '', $path);
    }
}
