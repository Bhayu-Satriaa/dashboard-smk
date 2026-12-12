<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tautan PKL -> siswa: simpan NISN dan id siswa hasil pencocokan nama. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peserta_didik_pkl', function (Blueprint $t) {
            $t->string('nisn', 20)->nullable()->index();
            $t->unsignedBigInteger('peserta_didik_id')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('peserta_didik_pkl', function (Blueprint $t) {
            $t->dropColumn(['nisn', 'peserta_didik_id']);
        });
    }
};