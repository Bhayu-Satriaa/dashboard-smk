<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_didik_pkl', function (Blueprint $table) {
            $table->id();
            $table->char('npsn', 8);
            $table->string('nama_peserta', 120);
            $table->string('kelas', 20);
            $table->string('konsentrasi_keahlian', 180);
            $table->string('nama_industri', 150);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->year('tahun_pelajaran');
            $table->enum('status', ['Belum Mulai', 'Sedang Berjalan', 'Selesai'])->default('Belum Mulai');
            $table->timestamps();

            $table->foreign('npsn')
                  ->references('NPSN')
                  ->on('tabel_sekolah')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_didik_pkl');
    }
};
