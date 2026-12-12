<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Rekap penelusuran lulusan per tahun (format pendataan provinsi):
 * lulusan, bekerja, masa tunggu, kesesuaian konsentrasi, UMP, melanjutkan, wirausaha.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penelusuran_lulusan', function (Blueprint $t) {
            $t->id();
            $t->char('npsn', 8)->index();
            $t->unsignedSmallInteger('tahun_lulus');
            $t->unsignedInteger('jumlah_lulusan')->default(0);
            $t->unsignedInteger('bekerja')->default(0);
            $t->unsignedInteger('masa_tunggu_kurang_3bulan')->default(0);
            $t->unsignedInteger('sesuai_konsentrasi')->default(0);
            $t->unsignedInteger('diatas_ump')->default(0);
            $t->unsignedInteger('melanjutkan')->default(0);
            $t->unsignedInteger('wirausaha')->default(0);
            $t->text('keterangan')->nullable();
            $t->timestamps();

            $t->unique(['npsn', 'tahun_lulus'], 'penelusuran_npsn_tahun_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penelusuran_lulusan');
    }
};