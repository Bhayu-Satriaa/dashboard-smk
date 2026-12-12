<?php
// Uji revisi: filter PTK, berkas guru magang, materi+dokumentasi guru tamu,
// unggah dokumen MoU, dan tab JK/kelas peserta didik aktif.
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\DapodikModuleController;
use App\Http\Controllers\GuruMagangIndustriController;
use App\Http\Controllers\GuruTamuController;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->setUser($user);
$session = app('session.store');
$session->start();

function permintaan(array $data = [], array $files = [])
{
    $req = Request::create('/', 'POST', $data, [], $files);
    $req->setLaravelSession(app('session.store'));
    app()->instance('request', $req);

    return $req;
}

function pdfPalsu(string $nama): UploadedFile
{
    $path = sys_get_temp_dir() . '/' . $nama;
    file_put_contents($path, "%PDF-1.4\n1 0 obj<</Type/Catalog>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF");

    return new UploadedFile($path, $nama, 'application/pdf', null, true);
}

echo '=== 1. FILTER PTK ===' . PHP_EOL;
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
foreach (['' => 'semua', 'pppk' => 'PPPK', 'pppk-paruh' => 'PPPK Paruh Waktu', 'asn' => 'ASN/PNS', 'honor' => 'Honor'] as $val => $label) {
    $url = '/data-guru' . ($val !== '' ? '?status=' . $val : '');
    $res = $kernel->handle(Request::create($url, 'GET'));
    $html = (string) $res->getContent();
    preg_match('/([\d\.]+)\s*PTK/', $html, $m);
    printf("  %-16s %d | %s PTK\n", $label, $res->getStatusCode(), $m[1] ?? '?');
}

echo PHP_EOL . '=== 2. GURU MAGANG + BERKAS ===' . PHP_EOL;
$req = permintaan([
    'nama_guru' => 'UJI MAGANG',
    'nama_perusahaan' => 'PT Uji',
    'alamat_perusahaan' => 'Jl. Uji',
    'kab_kota_perusahaan' => 'Samarinda',
    'provinsi_perusahaan' => 'Kalimantan Timur',
    'durasi_magang' => '3 bulan',
    'tanggal_mulai' => '2026-07-01',
    'tanggal_selesai' => '2026-09-30',
], [
    'surat_tugas' => pdfPalsu('surat-uji.pdf'),
    'sertifikat' => pdfPalsu('sertifikat-uji.pdf'),
]);
(new GuruMagangIndustriController())->store($req);
$row = DB::table('guru_magang_industri')->where('npsn', '30403017')->where('nama_guru', 'UJI MAGANG')->first();
printf("  tersimpan: %s | mulai=%s selesai=%s | surat=%s | sertifikat=%s\n",
    $row ? 'ya' : 'TIDAK',
    $row->tanggal_mulai ?? '-', $row->tanggal_selesai ?? '-',
    $row->surat_tugas ? 'ada' : 'kosong', $row->sertifikat ? 'ada' : 'kosong'
);
$fileAda = $row && file_exists(storage_path('app/public/' . $row->surat_tugas));
echo '  file surat di disk: ' . ($fileAda ? 'ada' : 'TIDAK') . PHP_EOL;
echo '  URL: ' . ($row ? \App\Support\Berkas::url($row->surat_tugas) : '-') . PHP_EOL;

// tanggal wajib
$req = permintaan([
    'nama_guru' => 'UJI TANPA TANGGAL', 'nama_perusahaan' => 'PT Uji',
    'alamat_perusahaan' => 'Jl', 'kab_kota_perusahaan' => 'Samarinda',
    'provinsi_perusahaan' => 'Kaltim', 'durasi_magang' => '3 bulan',
]);
try {
    (new GuruMagangIndustriController())->store($req);
    echo '  tanpa tanggal: LOLOS (seharusnya ditolak)' . PHP_EOL;
} catch (Illuminate\Validation\ValidationException $e) {
    $pesan = collect($e->errors())->flatten()->take(2)->implode('; ');
    echo '  tanpa tanggal: DITOLAK — ' . $pesan . PHP_EOL;
}

echo PHP_EOL . '=== 3. GURU TAMU + MATERI & DOKUMENTASI ===' . PHP_EOL;
$req = permintaan([
    'nama_guru_tamu' => 'UJI TAMU', 'tahun' => 2026,
    'kebutuhan_guru_tamu' => 'TKJ', 'jumlah_guru_tamu' => 2,
    'jumlah_capaian_pembelajaran' => 4, 'jumlah_jam_pelajaran' => 12,
    'materi_pembahasan' => 'Instalasi jaringan fiber optik',
], ['dokumentasi' => pdfPalsu('dok-uji.pdf')]);
(new GuruTamuController())->store($req);
$tamu = DB::table('guru_tamu')->where('npsn', '30403017')->where('nama_guru_tamu', 'UJI TAMU')->first();
printf("  tersimpan: %s | materi=%s | dokumentasi=%s\n",
    $tamu ? 'ya' : 'TIDAK',
    $tamu->materi_pembahasan ?? '-',
    $tamu->dokumentasi ? 'ada' : 'kosong'
);

echo PHP_EOL . '=== 4. DOKUMEN MOU ===' . PHP_EOL;
$mou = DB::table('mou_kerjasama')->where('npsn', '30403017')->first();
$req = permintaan([], ['dokumen' => pdfPalsu('mou-uji.pdf')]);
(new DapodikModuleController())->unggahDokumenMou($req, $mou->id);
$doc = DB::table('mou_dokumen')->where('npsn', '30403017')->latest('id')->first();
printf("  mou=%s | dokumen tersimpan=%s | nama=%s\n",
    mb_substr($mou->nama_dudi, 0, 30), $doc ? 'ya' : 'TIDAK', $doc->nama_asli ?? '-');

// render detail MoU
$res = $kernel->handle(Request::create('/mou-kerjasama/' . $mou->id, 'GET'));
$html = (string) $res->getContent();
printf("  halaman detail: %d | seksi dokumen=%s | form unggah=%s\n",
    $res->getStatusCode(),
    str_contains($html, 'Dokumen MoU') ? 'ya' : 'tidak',
    str_contains($html, 'mou.dokumen.upload') || str_contains($html, '/dokumen') ? 'ya' : 'tidak'
);

echo PHP_EOL . '=== 5. TAB PESERTA DIDIK AKTIF ===' . PHP_EOL;
foreach (['' => 'semua', '?jk=L' => 'L', '?jk=P' => 'P', '?kelas=X' => 'kelas X', '?kelas=XI' => 'kelas XI', '?kelas=XII' => 'kelas XII'] as $q => $label) {
    $res = $kernel->handle(Request::create('/peserta-aktif' . $q, 'GET'));
    $html = (string) $res->getContent();
    preg_match('/([\d\.]+)\s*siswa/i', strip_tags($html), $m);
    printf("  %-10s %d | %s siswa\n", $label, $res->getStatusCode(), $m[1] ?? '?');
}

// bersihkan data uji
echo PHP_EOL . '=== BERSIHKAN UJI ===' . PHP_EOL;
if ($row) {
    \App\Support\Berkas::hapus($row->surat_tugas);
    \App\Support\Berkas::hapus($row->sertifikat);
    DB::table('guru_magang_industri')->where('id', $row->id)->delete();
}
if ($tamu) {
    \App\Support\Berkas::hapus($tamu->dokumentasi);
    DB::table('guru_tamu')->where('id', $tamu->id)->delete();
}
if ($doc) {
    \App\Support\Berkas::hapus($doc->dokumen);
    DB::table('mou_dokumen')->where('id', $doc->id)->delete();
}
printf("  magang=%d tamu=%d mou_dokumen=%d\n",
    DB::table('guru_magang_industri')->where('npsn', '30403017')->count(),
    DB::table('guru_tamu')->where('npsn', '30403017')->count(),
    DB::table('mou_dokumen')->where('npsn', '30403017')->count()
);