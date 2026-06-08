<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni_bekerja', function (Blueprint $table) {
            $table->id();
            $table->char('npsn', 8);
            $table->string('nama_alumni', 120);
            $table->string('tahun_lulus', 4);
            $table->string('nama_perusahaan', 150);
            $table->string('posisi', 100)->nullable();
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
        Schema::dropIfExists('alumni_bekerja');
    }
};
