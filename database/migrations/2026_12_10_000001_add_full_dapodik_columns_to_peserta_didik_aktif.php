<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lengkapi tabel peserta_didik_aktif agar menampung SEMUA kolom ekspor dapodik
 * sheet "Daftar Peserta Didik" (66 kolom). Kolom yang tidak dipakai web tetap
 * disimpan; raw_json menyimpan baris mentah apa adanya untuk kolom versi baru.
 */
return new class extends Migration
{
    private array $columns = [
        'layak_pip' => 'string',          // Layak PIP (usulan dari sekolah)
        'alasan_layak_pip' => 'text',
        'kebutuhan_khusus' => 'string',
        'sekolah_asal' => 'string',
        'anak_ke' => 'string',
        'lintang' => 'string',
        'bujur' => 'string',
        'no_kk' => 'string',
        'berat_badan' => 'string',
        'tinggi_badan' => 'string',
        'lingkar_kepala' => 'string',
        'jml_saudara' => 'string',
        'jarak_rumah_km' => 'string',
    ];

    public function up(): void
    {
        Schema::table('peserta_didik_aktif', function (Blueprint $table) {
            foreach ($this->columns as $name => $type) {
                if (Schema::hasColumn('peserta_didik_aktif', $name)) {
                    continue;
                }
                match ($type) {
                    'text' => $table->text($name)->nullable(),
                    default => $table->string($name, 190)->nullable(),
                };
            }

            if (!Schema::hasColumn('peserta_didik_aktif', 'raw_json')) {
                $table->json('raw_json')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('peserta_didik_aktif', function (Blueprint $table) {
            foreach (array_keys($this->columns) as $name) {
                if (Schema::hasColumn('peserta_didik_aktif', $name)) {
                    $table->dropColumn($name);
                }
            }
            if (Schema::hasColumn('peserta_didik_aktif', 'raw_json')) {
                $table->dropColumn('raw_json');
            }
        });
    }
};