<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kunci unik data industri ikut tahun ajaran, supaya industri yang sama
 * boleh muncul di tahun ajaran berbeda.
 */
return new class extends Migration
{
    public function up(): void
    {
        // FK data_industri.npsn -> tabel_sekolah.NPSN butuh index yang dimulai
        // dari kolom npsn; index unik lama itu satu-satunya. Buat pengganti dulu.
        Schema::table('data_industri', function (Blueprint $t) {
            $t->index('npsn', 'data_industri_npsn_index');
        });

        Schema::table('data_industri', function (Blueprint $t) {
            $t->dropUnique('data_industri_npsn_nama_industri_unique');
            $t->unique(['npsn', 'nama_industri', 'tahun_ajaran'], 'data_industri_npsn_nama_tahun_unique');
        });
    }

    public function down(): void
    {
        Schema::table('data_industri', function (Blueprint $t) {
            $t->dropUnique('data_industri_npsn_nama_tahun_unique');
            $t->unique(['npsn', 'nama_industri'], 'data_industri_npsn_nama_industri_unique');
        });
    }
};
