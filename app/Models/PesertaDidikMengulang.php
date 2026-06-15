<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaDidikMengulang extends Model
{
    protected $table = 'peserta_didik_mengulang';

    protected $fillable = [
        'nama_peserta',
        'kelas',
        'konsentrasi_keahlian',
        'alasan',
        'tahun_ajaran',
        'status',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
