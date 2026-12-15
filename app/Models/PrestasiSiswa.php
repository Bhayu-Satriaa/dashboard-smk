<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrestasiSiswa extends Model
{
    protected $table = 'prestasi_siswa';

    protected $fillable = [
        'npsn', 'nama_siswa', 'nisn', 'kategori', 'tingkat_lomba', 'juara',
        'jenis_prestasi', 'nama_lomba', 'penyelenggara', 'hadiah', 'tanggal', 'tahun', 'keterangan',
    ];

    public const KATEGORI = [
        'Akademik' => 'Akademik',
        'Non-akademik' => 'Non-akademik',
    ];

    public const TINGKAT = [
        'Sekolah' => 'Sekolah',
        'Kecamatan' => 'Kecamatan',
        'Kab/Kota' => 'Kab/Kota',
        'Kota' => 'Kota',
        'Provinsi' => 'Provinsi',
        'Nasional' => 'Nasional',
        'Internasional' => 'Internasional',
    ];

    public const JUARA = [
        'Juara 1' => 'Juara 1',
        'Juara 2' => 'Juara 2',
        'Juara 3' => 'Juara 3',
        'Harapan 1' => 'Harapan 1',
        'Harapan 2' => 'Harapan 2',
        'Harapan 3' => 'Harapan 3',
        'Juara 4' => 'Juara 4',
        'Finalis' => 'Finalis',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
