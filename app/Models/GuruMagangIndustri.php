<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruMagangIndustri extends Model
{
    protected $fillable = [
        'nama_guru',
        'nama_perusahaan',
        'alamat_perusahaan',
        'kab_kota_perusahaan',
        'provinsi_perusahaan',
        'durasi_magang',
        'tanggal_mulai',
        'tanggal_selesai',
        'email_perusahaan',
        'no_telepon_perusahaan',
        'surat_tugas',
        'sertifikat',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    protected $table = 'guru_magang_industri';

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
