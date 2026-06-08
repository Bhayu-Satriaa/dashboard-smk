<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'nama_alumni',
    'tahun_lulus',
    'nama_perusahaan',
    'posisi',
    'status',
    'masa_tunggu_bulan',
    'sesuai_keahlian',
    'penghasilan_diatas_umr',
    'nama_pt',
    'jurusan',
])]
class AlumniBekerja extends Model
{
    protected $table = 'alumni_bekerja';

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
