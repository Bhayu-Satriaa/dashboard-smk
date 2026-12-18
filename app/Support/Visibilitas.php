<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menyembunyikan data dari batch unggahan yang di-toggle "Sembunyikan" di
 * halaman Riwayat Upload. Baris hasil impor menyimpan upload_batch_id.
 */
class Visibilitas
{
    private static ?array $cache = null;

    /** @return array<int, int> */
    public static function sembunyi(?string $npsn = null): array
    {
        if (!Schema::hasTable('riwayat_upload')) {
            return [];
        }

        if ($npsn !== null) {
            return DB::table('riwayat_upload')
                ->where('npsn', $npsn)->where('ditampilkan', 0)
                ->pluck('id')->map(fn ($v) => (int) $v)->all();
        }

        if (self::$cache === null) {
            self::$cache = DB::table('riwayat_upload')->where('ditampilkan', 0)
                ->pluck('id')->map(fn ($v) => (int) $v)->all();
        }

        return self::$cache;
    }

    public static function lupakanCache(): void
    {
        self::$cache = null;
    }

    /**
     * Filter query agar baris dari batch tersembunyi tidak ikut terhitung.
     * Baris dengan upload_batch_id NULL (data lama/manual) selalu tampil.
     */
    public static function filter($query, string $table, ?string $npsn = null)
    {
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'upload_batch_id')) {
            return $query;
        }

        $ids = self::sembunyi($npsn);
        if ($ids === []) {
            return $query;
        }

        return $query->where(function ($w) use ($ids) {
            $w->whereNull('upload_batch_id')->orWhereNotIn('upload_batch_id', $ids);
        });
    }
}
