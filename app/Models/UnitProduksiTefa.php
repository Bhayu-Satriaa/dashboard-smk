<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitProduksiTefa extends Model
{
    protected $table = 'unit_produksi_tefa';

    protected $fillable = [
        'npsn', 'kompetensi_keahlian', 'kelompok_produksi',
        'nama_unit_produksi', 'jenis', 'tahun', 'keterangan',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
