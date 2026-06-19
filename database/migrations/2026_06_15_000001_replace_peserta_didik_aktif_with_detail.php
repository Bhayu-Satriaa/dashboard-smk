<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('peserta_didik_aktif');

        Schema::create('peserta_didik_aktif', function (Blueprint $table) {
            $table->id();
            $table->char('npsn', 8);
            $table->string('nisn', 20);
            $table->string('nama', 150);
            $table->string('kompetensi_keahlian', 50);
            $table->string('kelas', 10);
            $table->string('rombel', 50)->nullable();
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
        Schema::dropIfExists('peserta_didik_aktif');
    }
};
