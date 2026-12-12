<?php
// Uji validasi tahun file: coba unggah file 2026 ke tahun 2024 (harus ditolak),
// lalu ke tahun yang benar (harus lolos).
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\DapodikModuleController;
use App\Http\Controllers\PesertaDidikAktifExcelImportController;
use App\Support\FileTahunDetector;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->setUser($user);
$session = app('session.store');
$session->start();

$daftar = __DIR__ . '/../data-excel/incoming/daftar_pd_2026-12-10.xlsx';
$sekolah = __DIR__ . '/../data-excel/incoming/sekolah_2026-09-26.xlsx';

echo 'DETEKSI:' . PHP_EOL;
printf("  daftar_pd  tanggal=%s tahun_ajaran=%s\n", FileTahunDetector::tanggalUnduh($daftar), FileTahunDetector::tahunAjaranDapodik($daftar));
printf("  sekolah    tanggal=%s tahun_ajaran=%s\n", FileTahunDetector::tanggalUnduh($sekolah), FileTahunDetector::tahunAjaranDapodik($sekolah));
echo '  tracer tahun lulus: ' . implode(', ', FileTahunDetector::tahunLulusTracer(__DIR__ . '/../data-excel/tracer/export_responden_alumni_satpen_1761793419.xlsx')) . PHP_EOL . PHP_EOL;

$coba = function (string $label, string $controller, string $method, string $path, string $tahun, ?string $kind = null) use ($session) {
    $upload = new UploadedFile($path, basename($path), null, null, true);
    $req = Request::create('/', 'POST', ['tahun' => $tahun], [], ['file' => $upload]);
    $req->setLaravelSession($session);
    app()->instance('request', $req);

    try {
        $out = $kind === null
            ? (new $controller())->{$method}($req)
            : (new $controller())->{$method}($req, $kind);
        $tipe = is_object($out) ? get_class($out) : gettype($out);
        $redirect = is_object($out) && method_exists($out, 'getTargetUrl') ? $out->getTargetUrl() : '';
        $err = session('errors') ? session('errors')->first('file') : null;
        printf("%-34s %s | %s\n", $label, $err ? 'DITOLAK' : 'LOLOS', $err ?: $tipe . ' ' . $redirect);
        session()->forget('errors');
    } catch (\Throwable $e) {
        printf("%-34s EXCEPTION: %s\n", $label, mb_substr($e->getMessage(), 0, 120));
    }
};

$coba('daftar_pd -> 2024/2025', PesertaDidikAktifExcelImportController::class, 'preview', $daftar, '2024/2025');
$coba('daftar_pd -> 2026/2027', PesertaDidikAktifExcelImportController::class, 'preview', $daftar, '2026/2027');
$coba('sekolah -> 2024/2025', DapodikModuleController::class, 'importPreview', $sekolah, '2024/2025', 'sekolah');
$coba('sekolah -> 2026/2027', DapodikModuleController::class, 'importPreview', $sekolah, '2026/2027', 'sekolah');
$coba('profil -> 2025/2026', DapodikModuleController::class, 'importPreview', __DIR__ . '/../data-excel/incoming/profil_2026-09-26.xlsx', '2025/2026', 'profil');