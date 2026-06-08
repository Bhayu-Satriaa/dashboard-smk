<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tabel_sekolah')) {
            Schema::create('tabel_sekolah', function (Blueprint $table) {
                $table->char('NPSN', 8)->primary();
                $table->string('NAMA_SEKOLAH', 100);
                $table->string('STATUS', 50)->nullable();
                $table->string('KAB_KOTA', 100)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_sekolah');
    }
};
