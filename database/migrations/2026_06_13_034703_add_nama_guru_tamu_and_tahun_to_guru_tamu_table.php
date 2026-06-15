<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('guru_tamu', function (Blueprint $table) {
            $table->string('nama_guru_tamu', 150)->after('npsn');
            $table->year('tahun')->after('nama_guru_tamu');
        });
    }

    public function down(): void
    {
        Schema::table('guru_tamu', function (Blueprint $table) {
            $table->dropColumn(['nama_guru_tamu', 'tahun']);
        });
    }
};
