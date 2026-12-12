<?php
// Uji CRUD model yang sebelumnya rusak karena #[Fillable]: industri & PKL.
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

$gagal = 0;

// --- Data industri ---
$before = DB::table('data_industri')->where('npsn', '30403017')->count();
$req = Request::create('/', 'POST', [
    'nama_industri' => 'UJI INDUSTRI',
    'bidang_usaha' => 'Uji',
    'alamat_industri' => 'Jl. Uji',
    'kab_kota' => 'Samarinda',
    'provinsi' => 'Kalimantan Timur',
]);
$req->setLaravelSession($session);
app()->instance('request', $req);

try {
    (new DataIndustriController())->store($req);
    $after = DB::table('data_industri')->where('npsn', '30403017')->count();
    printf("data_industri      %d -> %d  %s\n", $before, $after, $after > $before ? 'OK' : 'GAGAL');
    $after > $before or $gagal++;
} catch (\Throwable $e) {
    echo "data_industri      GAGAL: " . mb_substr($e->getMessage(), 0, 130) . PHP_EOL;
    $gagal++;
}
DB::table('data_industri')->where('npsn', '30403017')->where('nama_industri', 'UJI INDUSTRI')->delete();

// --- Peserta PKL ---
$industriId = DB::table('data_industri')->where('npsn', '30403017')->value('id');
$before = DB::table('peserta_didik_pkl')->where('npsn', '30403017')->count();
$req = Request::create('/', 'POST', [
    'nama_peserta' => 'UJI PKL',
    'kelas' => 'XII',
    'konsentrasi_keahlian' => 'TJKT',
    'data_industri_id' => $industriId,
    'tanggal_mulai' => '2026-07-01',
    'tahun_pelajaran' => 2026,
    'status' => 'Belum Mulai',
]);
$req->setLaravelSession($session);
app()->instance('request', $req);

try {
    (new PesertaDidikPklController())->store($req);
    $after = DB::table('peserta_didik_pkl')->where('npsn', '30403017')->count();
    printf("peserta_didik_pkl  %d -> %d  %s\n", $before, $after, $after > $before ? 'OK' : 'GAGAL');
    $after > $before or $gagal++;
} catch (\Throwable $e) {
    echo "peserta_didik_pkl  GAGAL: " . mb_substr($e->getMessage(), 0, 130) . PHP_EOL;
    $gagal++;
}
DB::table('peserta_didik_pkl')->where('npsn', '30403017')->where('nama_peserta', 'UJI PKL')->delete();

echo PHP_EOL . ($gagal === 0 ? "CRUD MODEL OK" : "ADA {$gagal} MASALAH") . PHP_EOL;
printf("sisa: industri=%d pkl=%d\n",
    DB::table('data_industri')->where('npsn', '30403017')->count(),
    DB::table('peserta_didik_pkl')->where('npsn', '30403017')->count()
);
