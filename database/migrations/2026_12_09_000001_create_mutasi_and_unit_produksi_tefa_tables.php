<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_didik_mutasi', function (Blueprint $table) {
            $table->id();
            $table->char('npsn', 8);
            $table->string('nisn', 20)->nullable();
            $table->string('nama_peserta', 120);
            $table->string('kelas', 20);
            $table->string('konsentrasi_keahlian', 180)->nullable();
            $table->enum('jenis_mutasi', ['Masuk', 'Keluar'])->default('Masuk');
            $table->date('tanggal_mutasi')->nullable();
            $table->text('alasan')->nullable();
            $table->string('sekolah_asal_tujuan', 180)->nullable();
            $table->string('tahun_ajaran', 10)->nullable();
            $table->timestamps();

            $table->foreign('npsn')->references('NPSN')->on('tabel_sekolah')
                  ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('unit_produksi_tefa', function (Blueprint $table) {
            $table->id();
            $table->char('npsn', 8);
            $table->string('kompetensi_keahlian', 180)->nullable();
            $table->string('kelompok_produksi', 120)->nullable();
            $table->string('nama_unit_produksi', 180);
            $table->string('jenis', 20)->default('UP');
            $table->string('tahun', 10)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('npsn')->references('NPSN')->on('tabel_sekolah')
                  ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_produksi_tefa');
        Schema::dropIfExists('peserta_didik_mutasi');
    }
};
