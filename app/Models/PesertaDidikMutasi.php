<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaDidikMutasi extends Model
{
    protected $table = 'peserta_didik_mutasi';

    protected $fillable = [
        'npsn', 'nisn', 'nama_peserta', 'kelas', 'konsentrasi_keahlian',
        'jenis_mutasi', 'tanggal_mutasi', 'alasan', 'sekolah_asal_tujuan', 'tahun_ajaran',
    ];

    protected $casts = ['tanggal_mutasi' => 'date'];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
