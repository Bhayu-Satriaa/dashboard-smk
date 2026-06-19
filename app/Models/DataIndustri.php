<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'nama_industri',
    'bidang_usaha',
    'alamat_industri',
    'kelurahan',
    'kab_kota',
    'provinsi',
    'email_industri',
    'no_telepon_industri',
    'file_csv',
])]
class DataIndustri extends Model
{
    protected $table = 'data_industri';

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
