<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru_magang_industri', function (Blueprint $table) {
            $table->id();
            $table->char('npsn', 8);
            $table->string('nama_guru', 120);
            $table->string('nama_perusahaan', 150);
            $table->text('alamat_perusahaan');
            $table->string('kab_kota_perusahaan', 80);
            $table->string('provinsi_perusahaan', 80);
            $table->string('durasi_magang', 50);
            $table->string('email_perusahaan', 120)->nullable();
            $table->string('no_telepon_perusahaan', 20)->nullable();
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
        Schema::dropIfExists('guru_magang_industri');
    }
};
