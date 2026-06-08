<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;

#[Fillable([
    'tahun_ajaran',
    'jumlah_kelas_x',
    'jumlah_kelas_xi',
    'jumlah_kelas_xii',
])]
class PesertaDidikKeseluruhan extends Model
{
    protected $table = 'peserta_didik_keseluruhan';

    protected function total(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->jumlah_kelas_x + $this->jumlah_kelas_xi + $this->jumlah_kelas_xii,
        );
    }

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
