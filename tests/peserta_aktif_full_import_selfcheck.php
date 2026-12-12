<?php
// Uji import penuh: semua kolom excel harus masuk DB + raw_json.
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AkunSekolah;
use App\Support\DapodikExcel;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$file = __DIR__ . '/../daftar_pd-SMK NEGERI 7 SAMARINDA-2026-04-21 09_57_05 (1).xlsx';
$akun = AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->login($akun);

$tmp = tempnam(sys_get_temp_dir(), 'pd') . '.xlsx';
copy($file, $tmp);

$request = Request::create('/peserta-aktif/import-excel/preview', 'POST', [], [], [
    'file' => new UploadedFile($tmp, basename($file), null, null, true),
]);
$request->setLaravelSession(app('session')->driver());
app()->instance('request', $request);

$ctrl = app(App\Http\Controllers\PesertaDidikAktifExcelImportController::class);

try {
    $view = $ctrl->preview($request);
    $html = method_exists($view, 'render') ? $view->render() : (string) $view;

    $siap = preg_match('/([\d.]+) baris siap diimport/', $html, $m) ? (int) str_replace('.', '', $m[1]) : 0;
    $kolom = preg_match('/<strong>(\d+) kolom<\/strong>/', $html, $m2) ? (int) $m2[1] : 0;
    $petakan = preg_match('/<strong>(\d+)<\/strong> kolom dipetakan/', $html, $m3) ? (int) $m3[1] : 0;

    echo "PREVIEW  baris=$siap  kolom_excel=$kolom  kolom_dipetakan=$petakan\n";

    if ($siap === 0) {
        echo "GAGAL: tidak ada baris valid\n";
        exit(1);
    }

    $ctrl->store();

    $total = DB::table('peserta_didik_aktif')->where('npsn', '30403017')->count();
    $withRaw = DB::table('peserta_didik_aktif')->where('npsn', '30403017')->whereNotNull('raw_json')->count();

    echo "STORE    tersimpan=$total  punya_raw_json=$withRaw\n";

    // cek 13 kolom baru benar-benar terisi
    $cek = DB::table('peserta_didik_aktif')->where('npsn', '30403017')
        ->select(['nama', 'nisn', 'kelas', 'konsentrasi_keahlian', 'sekolah_asal', 'anak_ke',
                  'lintang', 'bujur', 'berat_badan', 'tinggi_badan', 'lingkar_kepala',
                  'jml_saudara', 'jarak_rumah_km', 'layak_pip', 'kebutuhan_khusus'])
        ->first();

    echo "\nContoh baris:\n";
    foreach ((array) $cek as $k => $v) {
        printf("  %-22s = %s\n", $k, $v ?? '(null)');
    }

    $raw = DB::table('peserta_didik_aktif')->where('npsn', '30403017')->value('raw_json');
    $decoded = json_decode($raw, true) ?: [];
    echo "\nraw_json kolom: " . count($decoded) . "\n";
    echo "  contoh: " . implode(' | ', array_slice(array_keys($decoded), 0, 6)) . " ...\n";

    $ok = $total > 0 && $withRaw === $total && count($decoded) >= 60
        && $cek->sekolah_asal !== null && $cek->lintang !== null;

    echo $ok ? "\nSEMUA OK\n" : "\nADA MASALAH\n";
    exit($ok ? 0 : 1);
} catch (Throwable $e) {
    echo "ERROR " . get_class($e) . ': ' . $e->getMessage() . "\n";
    echo $e->getFile() . ':' . $e->getLine() . "\n";
    exit(1);
} finally {
    @unlink($tmp);
}