<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prestasi_siswa', function (Blueprint $table) {
            if (!Schema::hasColumn('prestasi_siswa', 'tahun')) {
                $table->year('tahun')->nullable()->after('tanggal');
            }
            if (!Schema::hasColumn('prestasi_siswa', 'penyelenggara')) {
                $table->string('penyelenggara')->nullable()->after('nama_lomba');
            }
            if (!Schema::hasColumn('prestasi_siswa', 'hadiah')) {
                $table->string('hadiah')->nullable()->after('penyelenggara');
            }
        });
    }

    public function down(): void
    {
        Schema::table('prestasi_siswa', function (Blueprint $table) {
            $table->dropColumn(['tahun', 'penyelenggara', 'hadiah']);
        });
    }
};
