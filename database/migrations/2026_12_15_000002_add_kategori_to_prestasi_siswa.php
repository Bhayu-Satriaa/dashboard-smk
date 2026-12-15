<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prestasi_siswa', function (Blueprint $table) {
            if (!Schema::hasColumn('prestasi_siswa', 'kategori')) {
                $table->string('kategori', 20)->default('Akademik')->after('npsn');
            }
        });
    }

    public function down(): void
    {
        Schema::table('prestasi_siswa', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};
