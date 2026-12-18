<?php
require '/var/www/bkk/vendor/autoload.php';
$app = require '/var/www/bkk/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;

$tables = ['guru_magang_industri','guru_tamu','peserta_didik_aktif','peserta_didik_pkl','peserta_didik_mengulang','peserta_didik_berhenti','peserta_didik_mutasi','prestasi_siswa','data_industri','mou_kerjasama','unit_produksi_tefa','dapodik_rombel','kompetensi_keahlian','alumni_bekerja','penelusuran_lulusan','dapodik_ptk'];
echo "TABEL dummy/total/distinct_npsn:\n";
foreach ($tables as $t) {
    $d = DB::table($t)->where('is_dummy',1)->count();
    $tot = DB::table($t)->count();
    $n = DB::table($t)->where('is_dummy',1)->distinct()->count('npsn');
    echo str_pad($t,24)." ".str_pad(number_format($d),9)." / ".str_pad(number_format($tot),9)." sekolah=".$n."\n";
}
echo "SMK7 dummy (harus 0 semua): ";
foreach (['peserta_didik_aktif','peserta_didik_pkl','data_industri','mou_kerjasama','prestasi_siswa','alumni_bekerja','dapodik_ptk'] as $t) {
    echo "$t=".DB::table($t)->where('npsn','30403017')->where('is_dummy',1)->count()." ";
}
echo "\n";

// sebaran per sekolah contoh
echo "\nContoh 4 sekolah (siswa/pkl/industri/mou/prestasi/alumni/rombel/kompetensi):\n";
foreach (DB::table('peserta_didik_aktif')->where('is_dummy',1)->distinct()->limit(4)->pluck('npsn') as $n) {
    $c = fn($t) => DB::table($t)->where('npsn',$n)->where('is_dummy',1)->count();
    echo "  $n: ".$c('peserta_didik_aktif')."/".$c('peserta_didik_pkl')."/".$c('data_industri')."/".$c('mou_kerjasama')."/".$c('prestasi_siswa')."/".$c('alumni_bekerja')."/".$c('dapodik_rombel')."/".$c('kompetensi_keahlian')."\n";
}

echo "\nRelasi PKL: link siswa=".DB::table('peserta_didik_pkl as p')->join('peserta_didik_aktif as a','a.id','=','p.peserta_didik_id')->where('p.is_dummy',1)->count()
    ." link industri=".DB::table('peserta_didik_pkl as p')->join('data_industri as i','i.id','=','p.data_industri_id')->where('p.is_dummy',1)->count()
    ." total=".DB::table('peserta_didik_pkl')->where('is_dummy',1)->count()."\n";

echo "\nVariasi field kosong (dummy):\n";
$f = [
  'peserta_didik_aktif' => ['hp','email','nik','no_kk','alamat','ayah_nama','ayah_penghasilan','penerima_kip'],
  'peserta_didik_pkl' => ['nama_pembimbing_2','no_mou','tanggal_selesai','sk_tugas'],
  'data_industri' => ['website','npwp','lintang','no_telepon_industri','email_industri'],
  'mou_kerjasama' => ['nomor_mou','tgl_selesai','contact_person'],
  'prestasi_siswa' => ['penyelenggara','hadiah','jenis_prestasi','tanggal','nisn'],
  'alumni_bekerja' => ['nama_perusahaan','nama_pt','nama_produk_usaha','nisn','jenis_kelamin'],
  'guru_tamu' => ['dokumentasi','materi_pembahasan'],
  'guru_magang_industri' => ['sertifikat','surat_tugas','tanggal_mulai'],
];
foreach ($f as $t => $cols) {
    $tot = DB::table($t)->where('is_dummy',1)->count();
    $out = [];
    foreach ($cols as $c) {
        $null = DB::table($t)->where('is_dummy',1)->where(fn($q) => $q->whereNull($c)->orWhere($c,''))->count();
        $out[] = "$c=".round($null*100/max(1,$tot))."%";
    }
    echo "  $t: ".implode(', ', $out)."\n";
}

echo "\nDistribusi status dummy:\n";
foreach ([['peserta_didik_pkl','status'],['alumni_bekerja','status'],['peserta_didik_mutasi','jenis_mutasi'],['prestasi_siswa','kategori'],['prestasi_siswa','tingkat_lomba']] as [$t,$c]) {
    $rows = DB::table($t)->where('is_dummy',1)->groupBy($c)->selectRaw("$c as v, count(*) n")->orderByDesc('n')->get();
    echo "  $t.$c: ".collect($rows)->map(fn($r) => ($r->v ?? 'NULL')."={$r->n}")->implode(', ')."\n";
}

echo "\nFile DB: ".round(filesize('/var/www/bkk/database/database.sqlite')/1024/1024,1)." MB\n";
