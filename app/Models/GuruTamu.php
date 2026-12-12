<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruTamu extends Model
{
    protected $fillable = [
        'nama_guru_tamu',
        'tahun',
        'kebutuhan_guru_tamu',
        'jumlah_guru_tamu',
        'jumlah_capaian_pembelajaran',
        'jumlah_jam_pelajaran',
        'materi_pembahasan',
        'dokumentasi',
    ];

    protected $table = 'guru_tamu';

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
