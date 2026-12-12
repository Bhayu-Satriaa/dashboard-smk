<?php
// Uji alur: file bertanda 2026/2027 diimpor ke 2024/2025
//  - preview harus LOLOS (muncul peringatan)
//  - store TANPA centang harus DITOLAK
//  - store DENGAN centang harus LOLOS
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\DapodikModuleController;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->setUser($user);
$session = app('session.store');
$session->start();

$file = __DIR__ . '/../data-excel/incoming/sekolah_2026-09-26.xlsx';
$tahunTarget = '2024/2025';

function buat($payload, $path, $files = true)
{
    $f = $files ? ['file' => new UploadedFile($path, basename($path), null, null, true)] : [];
    $req = Request::create('/', 'POST', $payload, [], $f);
    $req->setLaravelSession(app('session.store'));
    app()->instance('request', $req);

    return $req;
}

echo "1) PREVIEW file 2026 ke {$tahunTarget}" . PHP_EOL;
$req = buat(['tahun' => $tahunTarget], $file);
$view = (new DapodikModuleController())->importPreview($req, 'sekolah');
$data = $view->getData();
printf("   tahun dipilih=%s | tahun file=%s | peringatan=%s\n",
    $data['tahun'], $data['tahunFile'] ?? '-', ($data['tahunFile'] ?? null) !== $data['tahun'] ? 'muncul' : 'tidak');

echo PHP_EOL . "2) STORE tanpa centang" . PHP_EOL;
$before = DB::table('data_industri')->where('npsn', '30403017')->count();
$resp = (new DapodikModuleController())->importStore('sekolah');
$err = session('errors')?->first('konfirmasi_tahun');
echo '   hasil: ' . ($err ? 'DITOLAK' : 'LOLOS') . ' — ' . ($err ?: '-') . PHP_EOL;
$after = DB::table('data_industri')->where('npsn', '30403017')->count();
printf("   data_industri: %d -> %d\n", $before, $after);
session()->forget('errors');

echo PHP_EOL . "3) STORE dengan centang konfirmasi" . PHP_EOL;
$req = buat(['konfirmasi_tahun' => '1'], $file, false);
$resp = (new DapodikModuleController())->importStore('sekolah');
$err = session('errors')?->first();
echo '   hasil: ' . ($err ? 'DITOLAK: ' . $err : 'LOLOS') . PHP_EOL;
echo '   pesan: ' . (session('success') ?: '-') . PHP_EOL;
printf("   data_industri=%d | pkl=%d (tahun 2024/2025)\n",
    DB::table('data_industri')->where('npsn', '30403017')->where('tahun_ajaran', $tahunTarget)->count(),
    DB::table('peserta_didik_pkl')->where('npsn', '30403017')->where('tahun_ajaran', $tahunTarget)->count()
);

echo PHP_EOL . "4) Bersihkan data uji 2024/2025" . PHP_EOL;
foreach (['data_industri', 'mou_kerjasama', 'peserta_didik_pkl', 'kompetensi_keahlian', 'unit_produksi_tefa'] as $t) {
    DB::table($t)->where('npsn', '30403017')->where('tahun_ajaran', $tahunTarget)->delete();
    printf("   %-22s sisa %d\n", $t, DB::table($t)->where('npsn', '30403017')->count());
}