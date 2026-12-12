<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Revisi: berkas & periode untuk guru magang, materi + dokumentasi guru tamu,
 * dan dokumen MoU yang bisa diunggah terpisah dari data impor dapodik.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guru_magang_industri', function (Blueprint $t) {
            $t->date('tanggal_mulai')->nullable();
            $t->date('tanggal_selesai')->nullable();
            $t->string('surat_tugas', 255)->nullable();
            $t->string('sertifikat', 255)->nullable();
        });

        Schema::table('guru_tamu', function (Blueprint $t) {
            $t->text('materi_pembahasan')->nullable();
            $t->string('dokumentasi', 255)->nullable();
        });

        // Disimpan terpisah supaya dokumen tidak hilang saat file dapodik diimpor ulang.
        Schema::create('mou_dokumen', function (Blueprint $t) {
            $t->id();
            $t->char('npsn', 8)->index();
            $t->string('nama_dudi', 180);
            $t->string('nomor_mou', 120)->nullable();
            $t->string('dokumen', 255);
            $t->string('nama_asli', 200)->nullable();
            $t->timestamps();

            $t->index(['npsn', 'nomor_mou'], 'mou_dokumen_npsn_nomor_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mou_dokumen');

        Schema::table('guru_tamu', function (Blueprint $t) {
            $t->dropColumn(['materi_pembahasan', 'dokumentasi']);
        });

        Schema::table('guru_magang_industri', function (Blueprint $t) {
            $t->dropColumn(['tanggal_mulai', 'tanggal_selesai', 'surat_tugas', 'sertifikat']);
        });
    }
};