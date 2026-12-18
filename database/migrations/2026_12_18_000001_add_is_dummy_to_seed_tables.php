<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Penanda data dummy untuk semua tabel yang diisi seed uji skala.
 * is_dummy = 1 -> data dummy (bisa dihapus lewat tests/seed_dummy_sekolah.php --hapus),
 * is_dummy = 0 -> data asli hasil impor excel/dapodik.
 */
return new class extends Migration
{
    private array $tables = [
        'guru_magang_industri', 'guru_tamu',
        'peserta_didik_aktif', 'peserta_didik_pkl', 'peserta_didik_mengulang',
        'peserta_didik_berhenti', 'peserta_didik_mutasi',
        'prestasi_siswa', 'data_industri', 'mou_kerjasama', 'mou_dokumen',
        'unit_produksi_tefa', 'dapodik_rombel', 'kompetensi_keahlian',
        'alumni_bekerja', 'penelusuran_lulusan',
    ];

    public function up(): void
    {
        foreach ($this->tables as $t) {
            if (Schema::hasTable($t) && !Schema::hasColumn($t, 'is_dummy')) {
                Schema::table($t, function (Blueprint $table) {
                    $table->boolean('is_dummy')->default(false);
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $t) {
            if (Schema::hasTable($t) && Schema::hasColumn($t, 'is_dummy')) {
                Schema::table($t, function (Blueprint $table) {
                    $table->dropColumn('is_dummy');
                });
            }
        }
    }
};
