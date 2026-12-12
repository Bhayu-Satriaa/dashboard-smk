<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Ringkasan peserta didik dari sheet "Peserta Didik" (agregat, bukan daftar). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dapodik_statistik', function (Blueprint $t) {
            $t->id();
            $t->char('npsn', 8)->index();
            $t->string('tahun_ajaran', 9)->nullable()->index();
            $t->string('kelompok', 60);
            $t->string('label', 80);
            $t->unsignedInteger('l')->nullable();
            $t->unsignedInteger('p')->nullable();
            $t->unsignedInteger('total')->nullable();
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dapodik_statistik');
    }
};