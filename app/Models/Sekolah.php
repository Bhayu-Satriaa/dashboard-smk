<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $fillable = [
        'NAMA_SEKOLAH', 'STATUS', 'KAB_KOTA',
    ];

    protected $table = 'tabel_sekolah';
    protected $primaryKey = 'NPSN';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public function akunSekolah()
    {
        return $this->hasOne(AkunSekolah::class, 'npsn', 'NPSN');
    }
}
