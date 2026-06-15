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
        Schema::table('alumni_bekerja', function (Blueprint $table) {
            $table->string('nama_perusahaan', 150)->nullable()->change();
            $table->string('sesuai_keahlian', 30)->nullable()->change();
            $table->string('penghasilan_diatas_umr', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alumni_bekerja', function (Blueprint $table) {
            //
        });
    }
};
