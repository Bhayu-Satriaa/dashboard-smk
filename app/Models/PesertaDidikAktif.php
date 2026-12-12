<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaDidikAktif extends Model
{
    protected $table = 'peserta_didik_aktif';

    protected $fillable = [
        'npsn',
        'nisn',
        'nipd',
        'nama',
        'jk',
        'tempat_lahir',
        'tanggal_lahir',
        'nik',
        'agama',
        'alamat',
        'rt',
        'rw',
        'dusun',
        'kelurahan',
        'kecamatan',
        'kode_pos',
        'jenis_tinggal',
        'alat_transportasi',
        'telepon',
        'hp',
        'email',
        'skhun',
        'penerima_kps',
        'no_kps',
        'ayah_nama',
        'ayah_tahun_lahir',
        'ayah_jenjang_pendidikan',
        'ayah_pekerjaan',
        'ayah_penghasilan',
        'ayah_nik',
        'ibu_nama',
        'ibu_tahun_lahir',
        'ibu_jenjang_pendidikan',
        'ibu_pekerjaan',
        'ibu_penghasilan',
        'ibu_nik',
        'wali_nama',
        'wali_tahun_lahir',
        'wali_jenjang_pendidikan',
        'wali_pekerjaan',
        'wali_penghasilan',
        'wali_nik',
        'no_peserta_un',
        'no_seri_ijazah',
        'penerima_kip',
        'nomor_kip',
        'nama_di_kip',
        'nomor_kks',
        'no_reg_akta_lahir',
        'bank',
        'no_rekening',
        'rekening_atas_nama',
        'konsentrasi_keahlian',
        'kelas',
        'rombel',
        'layak_pip',
        'alasan_layak_pip',
        'kebutuhan_khusus',
        'sekolah_asal',
        'anak_ke',
        'lintang',
        'bujur',
        'no_kk',
        'berat_badan',
        'tinggi_badan',
        'lingkar_kepala',
        'jml_saudara',
        'jarak_rumah_km',
        'raw_json',
    ];

    protected $casts = [
        'raw_json' => 'array',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'npsn', 'NPSN');
    }
}
