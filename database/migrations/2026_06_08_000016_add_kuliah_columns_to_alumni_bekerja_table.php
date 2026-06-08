<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumni_bekerja', function (Blueprint $table) {
            $table->string('nama_pt', 150)->nullable()->after('penghasilan_diatas_umr');
            $table->string('jurusan', 100)->nullable()->after('nama_pt');
        });
    }

    public function down(): void
    {
        Schema::table('alumni_bekerja', function (Blueprint $table) {
            $table->dropColumn(['nama_pt', 'jurusan']);
        });
    }
};
