<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peserta_didik_aktif', function (Blueprint $table) {
            $table->string('skhun', 30)->nullable()->after('email');

            $table->string('penerima_kps', 10)->nullable()->after('skhun');
            $table->string('no_kps', 30)->nullable()->after('penerima_kps');

            $table->string('ayah_nama', 120)->nullable()->after('no_kps');
            $table->string('ayah_tahun_lahir', 4)->nullable()->after('ayah_nama');
            $table->string('ayah_jenjang_pendidikan', 50)->nullable()->after('ayah_tahun_lahir');
            $table->string('ayah_pekerjaan', 50)->nullable()->after('ayah_jenjang_pendidikan');
            $table->string('ayah_penghasilan', 50)->nullable()->after('ayah_pekerjaan');
            $table->string('ayah_nik', 20)->nullable()->after('ayah_penghasilan');

            $table->string('ibu_nama', 120)->nullable()->after('ayah_nik');
            $table->string('ibu_tahun_lahir', 4)->nullable()->after('ibu_nama');
            $table->string('ibu_jenjang_pendidikan', 50)->nullable()->after('ibu_tahun_lahir');
            $table->string('ibu_pekerjaan', 50)->nullable()->after('ibu_jenjang_pendidikan');
            $table->string('ibu_penghasilan', 50)->nullable()->after('ibu_pekerjaan');
            $table->string('ibu_nik', 20)->nullable()->after('ibu_penghasilan');

            $table->string('wali_nama', 120)->nullable()->after('ibu_nik');
            $table->string('wali_tahun_lahir', 4)->nullable()->after('wali_nama');
            $table->string('wali_jenjang_pendidikan', 50)->nullable()->after('wali_tahun_lahir');
            $table->string('wali_pekerjaan', 50)->nullable()->after('wali_jenjang_pendidikan');
            $table->string('wali_penghasilan', 50)->nullable()->after('wali_pekerjaan');
            $table->string('wali_nik', 20)->nullable()->after('wali_penghasilan');

            $table->string('no_peserta_un', 30)->nullable()->after('wali_nik');
            $table->string('no_seri_ijazah', 30)->nullable()->after('no_peserta_un');

            $table->string('penerima_kip', 10)->nullable()->after('no_seri_ijazah');
            $table->string('nomor_kip', 30)->nullable()->after('penerima_kip');
            $table->string('nama_di_kip', 120)->nullable()->after('nomor_kip');
            $table->string('nomor_kks', 30)->nullable()->after('nama_di_kip');

            $table->string('no_reg_akta_lahir', 50)->nullable()->after('nomor_kks');

            $table->string('bank', 50)->nullable()->after('no_reg_akta_lahir');
            $table->string('no_rekening', 30)->nullable()->after('bank');
            $table->string('rekening_atas_nama', 120)->nullable()->after('no_rekening');
        });
    }

    public function down(): void
    {
        Schema::table('peserta_didik_aktif', function (Blueprint $table) {
            $table->dropColumn([
                'skhun',
                'penerima_kps', 'no_kps',
                'ayah_nama', 'ayah_tahun_lahir', 'ayah_jenjang_pendidikan', 'ayah_pekerjaan', 'ayah_penghasilan', 'ayah_nik',
                'ibu_nama', 'ibu_tahun_lahir', 'ibu_jenjang_pendidikan', 'ibu_pekerjaan', 'ibu_penghasilan', 'ibu_nik',
                'wali_nama', 'wali_tahun_lahir', 'wali_jenjang_pendidikan', 'wali_pekerjaan', 'wali_penghasilan', 'wali_nik',
                'no_peserta_un', 'no_seri_ijazah',
                'penerima_kip', 'nomor_kip', 'nama_di_kip', 'nomor_kks',
                'no_reg_akta_lahir',
                'bank', 'no_rekening', 'rekening_atas_nama',
            ]);
        });
    }
};
