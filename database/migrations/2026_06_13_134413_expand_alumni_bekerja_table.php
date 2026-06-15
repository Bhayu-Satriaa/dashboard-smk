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
            // Expand existing columns
            $table->string('status', 50)->default('bekerja')->change();
            $table->string('sesuai_keahlian', 30)->default('Tidak')->change();
            $table->string('penghasilan_diatas_umr', 50)->default('Kurang dari UMP')->change();
            
            // Add new columns
            $table->string('nisn', 20)->nullable()->after('npsn');
            $table->string('kompetensi_keahlian', 100)->nullable()->after('nama_alumni');
            $table->string('program_keahlian', 100)->nullable()->after('kompetensi_keahlian');
            $table->string('bidang_keahlian', 100)->nullable()->after('program_keahlian');
            $table->string('jenis_kelamin', 1)->nullable()->after('bidang_keahlian');
            $table->string('provinsi_kerja', 100)->nullable()->after('posisi');
            $table->string('kota_kerja', 100)->nullable()->after('provinsi_kerja');
            $table->string('negara_kerja', 100)->nullable()->after('kota_kerja');
            $table->string('provinsi_usaha', 100)->nullable()->after('negara_kerja');
            $table->string('kota_usaha', 100)->nullable()->after('provinsi_usaha');
            $table->string('negara_usaha', 100)->nullable()->after('kota_usaha');
            $table->string('bidang_usaha', 100)->nullable()->after('negara_usaha');
            $table->string('jenis_usaha', 100)->nullable()->after('bidang_usaha');
            $table->string('nama_produk_usaha', 150)->nullable()->after('jenis_usaha');
            $table->string('keselarasan_studi', 30)->nullable()->after('jurusan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alumni_bekerja', function (Blueprint $table) {
            $table->dropColumn([
                'nisn', 'kompetensi_keahlian', 'program_keahlian', 'bidang_keahlian',
                'jenis_kelamin', 'provinsi_kerja', 'kota_kerja', 'negara_kerja',
                'provinsi_usaha', 'kota_usaha', 'negara_usaha', 'bidang_usaha',
                'jenis_usaha', 'nama_produk_usaha', 'keselarasan_studi'
            ]);
        });
    }
};
