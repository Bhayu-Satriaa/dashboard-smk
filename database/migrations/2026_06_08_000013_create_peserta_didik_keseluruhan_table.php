<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_didik_keseluruhan', function (Blueprint $table) {
            $table->id();
            $table->char('npsn', 8);
            $table->string('tahun_ajaran', 10);
            $table->unsignedInteger('jumlah_kelas_x')->default(0);
            $table->unsignedInteger('jumlah_kelas_xi')->default(0);
            $table->unsignedInteger('jumlah_kelas_xii')->default(0);
            $table->timestamps();

            $table->unique(['npsn', 'tahun_ajaran'], 'uq_keseluruhan_npsn_tahun');

            $table->foreign('npsn')
                  ->references('NPSN')
                  ->on('tabel_sekolah')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_didik_keseluruhan');
    }
};
