<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'nama_guru',
    'nama_perusahaan',
    'alamat_perusahaan',
    'kab_kota_perusahaan',
    'provinsi_perusahaan',
    'durasi_magang',
    'email_perusahaan',
    'no_telepon_perusahaan',
])]
class GuruMagangIndustri extends Model
{
    protected $table = 'guru_magang_industri';

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
