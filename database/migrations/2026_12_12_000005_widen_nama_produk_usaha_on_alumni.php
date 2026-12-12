<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Export tracer Vokasi mengisi "Nama Produk Usaha" dengan deskripsi panjang
 * (sampai ~1.050 karakter), tidak muat di varchar(150).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumni_bekerja', function (Blueprint $t) {
            $t->text('nama_produk_usaha')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('alumni_bekerja', function (Blueprint $t) {
            $t->string('nama_produk_usaha', 150)->nullable()->change();
        });
    }
};