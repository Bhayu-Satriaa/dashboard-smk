<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'peserta_didik_aktif', 'peserta_didik_pkl', 'peserta_didik_mengulang',
        'peserta_didik_berhenti', 'peserta_didik_mutasi', 'prestasi_siswa',
        'data_industri', 'mou_kerjasama', 'mou_dokumen', 'unit_produksi_tefa',
        'dapodik_rombel', 'kompetensi_keahlian', 'dapodik_ptk', 'dapodik_profil',
        'dapodik_statistik', 'alumni_bekerja', 'penelusuran_lulusan',
        'guru_magang_industri', 'guru_tamu',
    ];

    public function up(): void
    {
        if (!Schema::hasTable('riwayat_upload')) {
            Schema::create('riwayat_upload', function (Blueprint $table) {
                $table->id();
                $table->string('npsn')->index();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('jenis');                       // peserta_didik, data_sekolah, profil_sekolah, tracer_alumni, penelusuran
                $table->string('nama_file')->nullable();
                $table->string('hash_file', 64)->nullable();
                $table->string('tahun_ajaran')->nullable();
                $table->unsignedInteger('jumlah_baris')->default(0);
                $table->unsignedInteger('jumlah_duplikat')->default(0);
                $table->unsignedInteger('jumlah_dilewati')->default(0);
                $table->string('status')->default('berhasil'); // berhasil, sebagian, duplikat, gagal
                $table->text('catatan')->nullable();
                $table->boolean('ditampilkan')->default(true);
                $table->text('meta')->nullable();
                $table->timestamps();
            });
        }

        foreach ($this->tables as $t) {
            if (Schema::hasTable($t) && !Schema::hasColumn($t, 'upload_batch_id')) {
                Schema::table($t, function (Blueprint $table) {
                    $table->unsignedBigInteger('upload_batch_id')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_upload');
        foreach ($this->tables as $t) {
            if (Schema::hasTable($t) && Schema::hasColumn($t, 'upload_batch_id')) {
                Schema::table($t, function (Blueprint $table) {
                    $table->dropColumn('upload_batch_id');
                });
            }
        }
    }
};
