<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_industri', function (Blueprint $table) {
            $table->id();
            $table->char('npsn', 8);
            $table->string('nama_industri', 150);
            $table->text('alamat_industri');
            $table->string('kab_kota', 80);
            $table->string('provinsi', 80);
            $table->string('email_industri', 120)->nullable();
            $table->string('no_telepon_industri', 20)->nullable();
            $table->timestamps();

            $table->foreign('npsn')
                  ->references('NPSN')
                  ->on('tabel_sekolah')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_industri');
    }
};
