<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AkunSekolah;
use App\Models\PesertaDidikAktif;
use App\Support\DapodikSheetImporter;
use App\Support\RiwayatUpload;
use App\Support\Visibilitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$npsn = '30403017';
$user = AkunSekolah::where('npsn', $npsn)->firstOrFail();
Auth::guard('web')->setUser($user);
$gagal = 0;
$ok = function (string $label, bool $cond) use (&$gagal) {
    echo ($cond ? 'OK   ' : 'GAGAL') . " {$label}\n";
    if (!$cond) $gagal++;
};

// 1) halaman riwayat
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$res = $kernel->handle(Illuminate\Http\Request::create('/riwayat-upload', 'GET'));
$html = (string) $res->getContent();
$ok('halaman riwayat 200', $res->getStatusCode() === 200);
$ok('teks Riwayat Upload Data', str_contains($html, 'Riwayat Upload Data'));
$ok('info cut off', str_contains($html, 'Cut off'));

// 2) cut off importer: identik -> dilewati, beda -> masuk
$tahun = '2099/2100';
$batch = RiwayatUpload::catat($npsn, 'data_sekolah', ['tahun_ajaran' => $tahun, 'status' => 'berhasil']);
$base = ['nama_industri' => 'PT UJI CUTOFF A', 'alamat_industri' => 'Jl Uji 1', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'bidang_usaha' => 'Teknologi Informasi'];
$r1 = DapodikSheetImporter::replaceDetail('data-industri', $npsn, $tahun, [$base], $batch);
$ok('import pertama: 1 baris', $r1['saved'] === 1 && $r1['cutoff']['duplikat'] === 0);

$r2 = DapodikSheetImporter::replaceDetail('data-industri', $npsn, $tahun, [$base], $batch);
$ok('import ulang identik: saved 0 + semua_duplikat', $r2['saved'] === 0 && !empty($r2['cutoff']['semua_duplikat']) && $r2['cutoff']['duplikat'] === 1);

$base2 = $base;
$base2['bidang_usaha'] = 'Retail';
$baru = ['nama_industri' => 'PT UJI CUTOFF B', 'alamat_industri' => 'Jl Uji 2', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'bidang_usaha' => 'Perdagangan'];
$r3 = DapodikSheetImporter::replaceDetail('data-industri', $npsn, $tahun, [$base2, $baru], $batch);
$ok('import ubah+baru: saved 2, duplikat 0', $r3['saved'] === 2 && $r3['cutoff']['duplikat'] === 0);
$total = DB::table('data_industri')->where('npsn', $npsn)->where('tahun_ajaran', $tahun)->count();
$ok('jumlah baris tahun uji = 2', $total === 2);

// 3) toggle tampil/sembunyi memengaruhi hitungan
$riwId = RiwayatUpload::catat($npsn, 'peserta_didik', ['tahun_ajaran' => '2099/2100', 'status' => 'berhasil', 'nama_file' => 'uji-toggle.xlsx']);
DB::table('peserta_didik_aktif')->insert([
    'npsn' => $npsn, 'nisn' => '9999999999', 'nama' => 'UJI TOGGLE HIDDEN',
    'kelas' => 'X', 'konsentrasi_keahlian' => 'Animasi', 'tahun_ajaran' => '2099/2100',
    'upload_batch_id' => $riwId, 'created_at' => now(), 'updated_at' => now(),
]);
$hitung = fn () => Visibilitas::filter(PesertaDidikAktif::where('npsn', $npsn)->where('tahun_ajaran', '2099/2100'), 'peserta_didik_aktif', $npsn)->count();
$ok('sebelum toggle tampil = 1', $hitung() === 1);

$ctrl = $app->make(App\Http\Controllers\RiwayatUploadController::class);
$ctrl->toggle(Illuminate\Http\Request::create('/riwayat-upload/' . $riwId . '/toggle', 'POST'), $riwId);
$ok('setelah toggle disembunyikan = 0', $hitung() === 0);
$ok('riwayat ditampilkan=0', (int) DB::table('riwayat_upload')->where('id', $riwId)->value('ditampilkan') === 0);

$ctrl->toggle(Illuminate\Http\Request::create('/riwayat-upload/' . $riwId . '/toggle', 'POST'), $riwId);
$ok('toggle balik: tampil lagi = 1', $hitung() === 1);

// bersihkan data uji
DB::table('data_industri')->where('npsn', $npsn)->where('tahun_ajaran', $tahun)->delete();
DB::table('peserta_didik_aktif')->where('nisn', '9999999999')->delete();
DB::table('riwayat_upload')->whereIn('id', [$batch, $riwId])->delete();

echo $gagal === 0 ? "SEMUA OK\n" : "GAGAL: {$gagal}\n";
exit($gagal === 0 ? 0 : 1);
