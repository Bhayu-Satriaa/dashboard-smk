<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaDidikAktif extends Model
{
    protected $table = 'peserta_didik_aktif';

    protected $fillable = [
        'npsn',
        'nisn',
        'nama',
        'konsentrasi_keahlian',
        'kelas',
        'rombel',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
