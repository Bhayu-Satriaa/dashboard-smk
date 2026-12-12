<?php
// Uji langsung: render preview import dapodik dengan variabel $errors berupa ARRAY.
// Dulu ini memicu 500 "Call to a member function any() on array".
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

$akun = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->login($akun);

$fail = 0;

foreach ([
    ['peserta-pkl/import-dapodik', App\Http\Controllers\PesertaDidikPklDapodikImportController::class, 'Praktek Industri'],
    ['data-industri/import-dapodik', App\Http\Controllers\DataIndustriDapodikImportController::class, 'Relasi DUDI'],
] as [$label, $class, $sheet]) {
    $src = __DIR__ . '/../' . ($sheet === 'Relasi DUDI'
        ? 'sekolah_smk_-SMK NEGERI 7 SAMARINDA-2026-09-26 19_20_42 (1).xlsx'
        : 'sekolah_smk_-SMK NEGERI 7 SAMARINDA-2026-09-26 19_20_42 (1).xlsx');

    $tmp = tempnam(sys_get_temp_dir(), 'xlsx') . '.xlsx';
    copy($src, $tmp);

    $file = new UploadedFile($tmp, basename($src), null, null, true);

    $request = Request::create('/' . $label . '/preview', 'POST', [], [], ['file' => $file]);
    $request->setLaravelSession(app('session')->driver());
    app()->instance('request', $request);

    try {
        $controller = app($class);
        $response = $controller->preview($request);
        $html = is_object($response) && method_exists($response, 'render') ? $response->render() : (string) $response;

        $valid = null;
        if (preg_match('/Total: <strong>(\d+)<\/strong>/', $html, $m)) {
            $valid = $m[1];
        } elseif (preg_match('/(\d+)\s*baris siap diimport/', $html, $m)) {
            $valid = $m[1];
        }

        echo "OK   $label  valid=" . ($valid ?? '?') . "  html=" . strlen($html) . " bytes\n";
        if ($valid === null || (int) $valid === 0) {
            $fail++;
        }
    } catch (Throwable $e) {
        echo "FAIL $label  " . get_class($e) . ': ' . $e->getMessage() . "\n";
        $fail++;
    } finally {
        @unlink($tmp);
    }
}

echo $fail === 0 ? "\nSEMUA OK\n" : "\n$fail GAGAL\n";
exit($fail === 0 ? 0 : 1);