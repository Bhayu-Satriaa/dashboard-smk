<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Penyimpanan berkas unggahan sederhana di disk "public".
 * URL dibuat relatif (/storage/...) supaya tidak bergantung APP_URL.
 */
class Berkas
{
    public static function simpan(?UploadedFile $file, string $folder): ?string
    {
        if (!$file) {
            return null;
        }

        $nama = uniqid() . '-' . preg_replace('/[^A-Za-z0-9._-]+/', '-', $file->getClientOriginalName());

        return $file->storeAs($folder, $nama, 'public');
    }

    public static function hapus(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        return $path ? '/storage/' . ltrim($path, '/') : null;
    }
}
