<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['NAMA_SEKOLAH', 'STATUS', 'KAB_KOTA'])]
class Sekolah extends Model
{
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
