<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestasi_siswa', function (Blueprint $table) {
            $table->id();
            $table->string('npsn', 20)->index();
            $table->string('nama_siswa');
            $table->string('nisn', 30)->nullable();
            $table->string('tingkat_lomba', 40);
            $table->string('juara', 40);
            $table->string('jenis_prestasi')->nullable();
            $table->string('nama_lomba')->nullable();
            $table->date('tanggal')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestasi_siswa');
    }
};
