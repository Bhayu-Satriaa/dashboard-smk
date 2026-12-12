<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel & kolom untuk impor semua sheet dapodik (file sekolah + file profil).
 * Prinsip: kolom yang dipakai web + raw_json berisi SELURUH kolom asli excel.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mou_kerjasama', function (Blueprint $t) {
            $t->id();
            $t->char('npsn', 8)->index();
            $t->string('nama_dudi', 180)->nullable();
            $t->string('jenis_kerjasama', 180)->nullable();
            $t->string('nomor_mou', 120)->nullable();
            $t->string('judul_mou', 200)->nullable();
            $t->date('tgl_mulai')->nullable();
            $t->date('tgl_selesai')->nullable();
            $t->string('npwp_dudi', 40)->nullable();
            $t->string('bidang_usaha', 180)->nullable();
            $t->string('telp_kantor', 40)->nullable();
            $t->string('fax', 40)->nullable();
            $t->string('contact_person', 120)->nullable();
            $t->string('telp_contact', 40)->nullable();
            $t->string('jabatan_contact', 120)->nullable();
            $t->json('raw_json')->nullable();
            $t->timestamps();
        });

        Schema::create('kompetensi_keahlian', function (Blueprint $t) {
            $t->id();
            $t->char('npsn', 8)->index();
            $t->string('bidang_keahlian', 150)->nullable();
            $t->string('program_keahlian', 150)->nullable();
            $t->string('kompetensi_keahlian', 150)->nullable();
            $t->string('sk_izin', 120)->nullable();
            $t->date('tanggal_izin')->nullable();
            $t->integer('jumlah_pendaftar')->nullable();
            $t->json('raw_json')->nullable();
            $t->timestamps();
        });

        Schema::create('dapodik_ptk', function (Blueprint $t) {
            $t->id();
            $t->char('npsn', 8)->index();
            $t->string('nama', 150);
            $t->string('nuptk', 40)->nullable();
            $t->char('jk', 1)->nullable();
            $t->string('tempat_lahir', 80)->nullable();
            $t->date('tanggal_lahir')->nullable();
            $t->string('nip', 40)->nullable();
            $t->string('status_kepegawaian', 60)->nullable();
            $t->string('jenis_ptk', 60)->nullable();
            $t->string('gelar_depan', 40)->nullable();
            $t->string('gelar_belakang', 40)->nullable();
            $t->string('jenjang', 20)->nullable();
            $t->string('jurusan', 120)->nullable();
            $t->string('sertifikasi', 120)->nullable();
            $t->date('tmt_kerja')->nullable();
            $t->string('tugas_tambahan', 150)->nullable();
            $t->text('mengajar')->nullable();
            $t->string('jam_tugas_tambahan', 20)->nullable();
            $t->string('jjm', 20)->nullable();
            $t->string('total_jjm', 20)->nullable();
            $t->string('siswa', 40)->nullable();
            $t->text('kompetensi')->nullable();
            $t->string('nik', 40)->nullable();
            $t->string('jabatan_ptk', 180)->nullable();
            $t->json('raw_json')->nullable();
            $t->timestamps();
        });

        Schema::create('dapodik_rombel', function (Blueprint $t) {
            $t->id();
            $t->char('npsn', 8)->index();
            $t->string('nama_rombel', 80);
            $t->string('tingkat_kelas', 10)->nullable();
            $t->integer('siswa_l')->nullable();
            $t->integer('siswa_p')->nullable();
            $t->integer('siswa_total')->nullable();
            $t->string('wali_kelas', 150)->nullable();
            $t->string('kurikulum', 150)->nullable();
            $t->string('ruangan', 150)->nullable();
            $t->json('raw_json')->nullable();
            $t->timestamps();
        });

        Schema::create('dapodik_blockgrant', function (Blueprint $t) {
            $t->id();
            $t->char('npsn', 8)->index();
            $t->string('tahun', 10)->nullable();
            $t->string('jenis_bantuan', 150)->nullable();
            $t->string('sumber_bantuan', 150)->nullable();
            $t->decimal('besar_bantuan', 18, 2)->nullable();
            $t->decimal('dana_pendamping', 18, 2)->nullable();
            $t->string('peruntukan_dana', 200)->nullable();
            $t->json('raw_json')->nullable();
            $t->timestamps();
        });

        Schema::create('dapodik_profil', function (Blueprint $t) {
            $t->id();
            $t->char('npsn', 8)->index();
            $t->string('label', 150);
            $t->text('nilai')->nullable();
            $t->string('kelompok', 100)->nullable();
            $t->unsignedSmallInteger('urutan')->default(0);
            $t->json('raw_json')->nullable();
            $t->timestamps();
        });

        // Kolom tambahan sheet Relasi DUDI
        Schema::table('data_industri', function (Blueprint $t) {
            $t->string('rt', 10)->nullable();
            $t->string('rw', 10)->nullable();
            $t->string('dusun', 120)->nullable();
            $t->string('kecamatan', 120)->nullable();
            $t->string('kode_pos', 10)->nullable();
            $t->string('lintang', 30)->nullable();
            $t->string('bujur', 30)->nullable();
            $t->string('fax', 40)->nullable();
            $t->string('website', 150)->nullable();
            $t->string('npwp', 40)->nullable();
            $t->json('raw_json')->nullable();
        });

        // Kolom tambahan sheet Praktek Industri
        Schema::table('peserta_didik_pkl', function (Blueprint $t) {
            $t->string('no_mou', 120)->nullable();
            $t->string('jenis_aktivitas', 120)->nullable();
            $t->string('judul_aktivitas', 180)->nullable();
            $t->string('sk_tugas', 120)->nullable();
            $t->date('tanggal_tugas')->nullable();
            $t->string('tingkat_pendidikan', 10)->nullable();
            $t->string('rombel', 60)->nullable();
            $t->json('raw_json')->nullable();
        });

        Schema::table('unit_produksi_tefa', function (Blueprint $t) {
            $t->json('raw_json')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('unit_produksi_tefa', fn (Blueprint $t) => $t->dropColumn('raw_json'));
        Schema::table('peserta_didik_pkl', fn (Blueprint $t) => $t->dropColumn([
            'no_mou', 'jenis_aktivitas', 'judul_aktivitas', 'sk_tugas',
            'tanggal_tugas', 'tingkat_pendidikan', 'rombel', 'raw_json',
        ]));
        Schema::table('data_industri', fn (Blueprint $t) => $t->dropColumn([
            'rt', 'rw', 'dusun', 'kecamatan', 'kode_pos', 'lintang', 'bujur',
            'fax', 'website', 'npwp', 'raw_json',
        ]));

        Schema::dropIfExists('dapodik_profil');
        Schema::dropIfExists('dapodik_blockgrant');
        Schema::dropIfExists('dapodik_rombel');
        Schema::dropIfExists('dapodik_ptk');
        Schema::dropIfExists('kompetensi_keahlian');
        Schema::dropIfExists('mou_kerjasama');
    }
};
