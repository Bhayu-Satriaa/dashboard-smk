<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'nama_guru_tamu',
    'tahun',
    'kebutuhan_guru_tamu',
    'jumlah_guru_tamu',
    'jumlah_capaian_pembelajaran',
    'jumlah_jam_pelajaran',
])]
class GuruTamu extends Model
{
    protected $table = 'guru_tamu';

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
