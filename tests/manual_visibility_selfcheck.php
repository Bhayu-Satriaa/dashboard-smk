<?php
// Pastikan entri manual ikut terlihat di daftar yang difilter per tahun ajaran.
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\DataIndustriController;
use App\Http\Controllers\PesertaDidikPklController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->setUser($user);
$session = app('session.store');
$session->start();

$tahun = App\Support\TahunAjaran::berjalan();
echo "tahun berjalan = {$tahun}" . PHP_EOL;

// industri manual
$req = Request::create('/', 'POST', [
    'nama_industri' => 'UJI VISIBILITAS',
    'bidang_usaha' => 'Uji',
    'alamat_industri' => 'Jl. Uji',
    'kab_kota' => 'Samarinda',
    'provinsi' => 'Kalimantan Timur',
]);
$req->setLaravelSession($session);
app()->instance('request', $req);
(new DataIndustriController())->store($req);

$row = DB::table('data_industri')->where('npsn', '30403017')->where('nama_industri', 'UJI VISIBILITAS')->first();
printf("industri manual: tahun_ajaran=%s\n", var_export($row->tahun_ajaran ?? null, true));

// PKL manual
$industriId = DB::table('data_industri')->where('npsn', '30403017')->value('id');
$req = Request::create('/', 'POST', [
    'nama_peserta' => 'UJI VISIBILITAS',
    'kelas' => 'XII',
    'konsentrasi_keahlian' => 'TJKT',
    'data_industri_id' => $industriId,
    'tanggal_mulai' => '2026-07-01',
    'tahun_pelajaran' => 2026,
    'status' => 'Belum Mulai',
]);
$req->setLaravelSession($session);
app()->instance('request', $req);
(new PesertaDidikPklController())->store($req);

$row = DB::table('peserta_didik_pkl')->where('npsn', '30403017')->where('nama_peserta', 'UJI VISIBILITAS')->first();
printf("pkl manual: tahun_ajaran=%s\n", var_export($row->tahun_ajaran ?? null, true));

// apakah muncul di query daftar (filter tahun)
$industriTampil = DB::table('data_industri')->where('npsn', '30403017')->where('tahun_ajaran', $tahun)->where('nama_industri', 'UJI VISIBILITAS')->exists();
$pklTampil = DB::table('peserta_didik_pkl')->where('npsn', '30403017')->where('tahun_ajaran', $tahun)->where('nama_peserta', 'UJI VISIBILITAS')->exists();

echo "industri tampil di filter: " . ($industriTampil ? 'YA' : 'TIDAK') . PHP_EOL;
echo "pkl tampil di filter: " . ($pklTampil ? 'YA' : 'TIDAK') . PHP_EOL;

DB::table('peserta_didik_pkl')->where('npsn', '30403017')->where('nama_peserta', 'UJI VISIBILITAS')->delete();
DB::table('data_industri')->where('npsn', '30403017')->where('nama_industri', 'UJI VISIBILITAS')->delete();

printf(
    PHP_EOL . "setelah bersih: industri=%d pkl=%d" . PHP_EOL,
    DB::table('data_industri')->where('npsn', '30403017')->count(),
    DB::table('peserta_didik_pkl')->where('npsn', '30403017')->count()
);
