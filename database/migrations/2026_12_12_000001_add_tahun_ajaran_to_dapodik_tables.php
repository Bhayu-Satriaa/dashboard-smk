<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Impor per tahun ajaran: data tahun lama tetap tersimpan saat mengunggah
 * file tahun baru. Impor hanya mengganti data pada tahun ajaran yang sama.
 */
return new class extends Migration
{
    private const TABLES = [
        'data_industri',
        'peserta_didik_pkl',
        'mou_kerjasama',
        'kompetensi_keahlian',
        'unit_produksi_tefa',
        'dapodik_ptk',
        'dapodik_rombel',
        'dapodik_blockgrant',
        'dapodik_profil',
        'peserta_didik_aktif',
    ];

    public function up(): void
    {
        $tahun = \App\Support\TahunAjaran::berjalan();

        foreach (self::TABLES as $table) {
            if (!Schema::hasTable($table) || Schema::hasColumn($table, 'tahun_ajaran')) {
                continue;
            }

            Schema::table($table, function (Blueprint $t) {
                $t->string('tahun_ajaran', 9)->nullable()->index();
            });

            // Data yang sudah ada dianggap milik tahun ajaran berjalan.
            DB::table($table)->whereNull('tahun_ajaran')->update(['tahun_ajaran' => $tahun]);
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'tahun_ajaran')) {
                Schema::table($table, fn (Blueprint $t) => $t->dropColumn('tahun_ajaran'));
            }
        }
    }
};
