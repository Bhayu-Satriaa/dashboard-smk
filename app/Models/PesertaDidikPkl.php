<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class PesertaDidikPkl extends Model
{
    protected $fillable = [
        'npsn',
        'nama_peserta',
        'kelas',
        'konsentrasi_keahlian',
        'nama_industri',
        'nama_pembimbing_1',
        'nama_pembimbing_2',
        'tanggal_mulai',
        'tanggal_selesai',
        'tahun_pelajaran',
        'status',
    ];

    protected $table = 'peserta_didik_pkl';

    protected function durasi(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->tanggal_selesai
                ? Carbon::parse($this->tanggal_mulai)->diffInDays($this->tanggal_selesai) . ' hari'
                : '-'
        );
    }

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }

    public function dataIndustri()
    {
        return $this->belongsTo(DataIndustri::class, 'data_industri_id');
    }
}
