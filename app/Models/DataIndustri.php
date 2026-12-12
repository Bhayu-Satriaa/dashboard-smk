<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataIndustri extends Model
{
    protected $fillable = [
        'nama_industri',
        'bidang_usaha',
        'alamat_industri',
        'kelurahan',
        'kab_kota',
        'provinsi',
        'email_industri',
        'no_telepon_industri',
        'file_csv',
    ];

    protected $table = 'data_industri';

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
