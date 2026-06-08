<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumni_bekerja', function (Blueprint $table) {
            $table->string('status', 20)->default('bekerja')->after('posisi');
            $table->unsignedInteger('masa_tunggu_bulan')->nullable()->after('status');
            $table->boolean('sesuai_keahlian')->default(false)->after('masa_tunggu_bulan');
            $table->boolean('penghasilan_diatas_umr')->default(false)->after('sesuai_keahlian');
        });
    }

    public function down(): void
    {
        Schema::table('alumni_bekerja', function (Blueprint $table) {
            $table->dropColumn(['status', 'masa_tunggu_bulan', 'sesuai_keahlian', 'penghasilan_diatas_umr']);
        });
    }
};
