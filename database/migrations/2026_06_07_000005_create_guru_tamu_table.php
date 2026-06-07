<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru_tamu', function (Blueprint $table) {
            $table->id();
            $table->char('npsn', 8);
            $table->text('kebutuhan_guru_tamu');
            $table->unsignedInteger('jumlah_guru_tamu');
            $table->unsignedInteger('jumlah_capaian_pembelajaran');
            $table->unsignedInteger('jumlah_jam_pelajaran');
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
        Schema::dropIfExists('guru_tamu');
    }
};
