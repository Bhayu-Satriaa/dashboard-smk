<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peserta_didik_aktif', function (Blueprint $table) {
            $table->string('nipd', 20)->nullable()->after('nisn');
            $table->string('jk', 1)->nullable()->after('nama');
            $table->string('tempat_lahir', 80)->nullable()->after('jk');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('nik', 20)->nullable()->after('tanggal_lahir');
            $table->string('agama', 20)->nullable()->after('nik');
            $table->text('alamat')->nullable()->after('agama');
            $table->string('rt', 5)->nullable()->after('alamat');
            $table->string('rw', 5)->nullable()->after('rt');
            $table->string('dusun', 80)->nullable()->after('rw');
            $table->string('kelurahan', 80)->nullable()->after('dusun');
            $table->string('kecamatan', 80)->nullable()->after('kelurahan');
            $table->string('kode_pos', 10)->nullable()->after('kecamatan');
            $table->string('jenis_tinggal', 50)->nullable()->after('kode_pos');
            $table->string('alat_transportasi', 50)->nullable()->after('jenis_tinggal');
            $table->string('telepon', 20)->nullable()->after('alat_transportasi');
            $table->string('hp', 20)->nullable()->after('telepon');
            $table->string('email', 120)->nullable()->after('hp');
        });
    }

    public function down(): void
    {
        Schema::table('peserta_didik_aktif', function (Blueprint $table) {
            $table->dropColumn([
                'nipd', 'jk', 'tempat_lahir', 'tanggal_lahir', 'nik', 'agama',
                'alamat', 'rt', 'rw', 'dusun', 'kelurahan', 'kecamatan',
                'kode_pos', 'jenis_tinggal', 'alat_transportasi',
                'telepon', 'hp', 'email',
            ]);
        });
    }
};
