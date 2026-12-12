<?php
// Render halaman pratinjau + filter tahun ajaran (tanpa HTTP).
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\DapodikModuleController;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->setUser($user);

$upload = new UploadedFile(
    __DIR__ . '/../data-excel/incoming/profil_2026-09-26.xlsx',
    'profil-SMK_NEGERI_7_SAMARINDA-2026-09-26.xlsx',
    null,
    null,
    true
);

$request = Request::create('/import/profil', 'POST', ['tahun' => '2025/2026'], [], ['file' => $upload]);
$request->setLaravelSession(app('session.store'));
app()->instance('request', $request);

$view = (new DapodikModuleController())->importPreview($request, 'profil');
$html = $view->render();

echo 'preview render: ' . strlen($html) . " bytes\n";
echo 'menyebut tahun: ' . (str_contains($html, '2025/2026') ? 'ya' : 'TIDAK') . "\n";
echo 'tombol import ada: ' . (str_contains($html, 'Import sekarang') ? 'ya' : 'TIDAK') . "\n";

// bersihkan file sementara
$path = session('dapodik.upload.profil');
if ($path) {
    Illuminate\Support\Facades\Storage::disk('local')->delete($path);
}
session()->forget(['dapodik.upload.profil', 'dapodik.tahun.profil']);

// filter tahun tanpa data
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
foreach (['data-industri?tahun_ajaran=2025/2026', 'peserta-aktif?tahun_ajaran=2025/2026', 'data-guru?tahun=2025/2026'] as $url) {
    $res = $kernel->handle(Request::create('/' . $url, 'GET'));
    $body = (string) $res->getContent();
    printf("%-42s %d  kosong=%s\n", $url, $res->getStatusCode(), str_contains($body, 'Belum ada data') || str_contains($body, 'Tidak ada hasil') ? 'ya' : 'tidak');
}
