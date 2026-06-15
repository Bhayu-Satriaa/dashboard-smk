<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniBekerja extends Model
{
    protected $table = 'alumni_bekerja';

    protected $fillable = [
        'npsn',
        'nisn',
        'nama_alumni',
        'kompetensi_keahlian',
        'program_keahlian',
        'bidang_keahlian',
        'jenis_kelamin',
        'tahun_lulus',
        'nama_perusahaan',
        'posisi',
        'provinsi_kerja',
        'kota_kerja',
        'negara_kerja',
        'status',
        'masa_tunggu_bulan',
        'sesuai_keahlian',
        'penghasilan_diatas_umr',
        'nama_pt',
        'jurusan',
        'keselarasan_studi',
        'provinsi_usaha',
        'kota_usaha',
        'negara_usaha',
        'bidang_usaha',
        'jenis_usaha',
        'nama_produk_usaha',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
