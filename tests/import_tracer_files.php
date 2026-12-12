<?php
// Impor 3 file export tracer ke alumni_bekerja lewat controller yang sudah ada.
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\AlumniBekerjaExcelImportController;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->setUser($user);
$session = app('session.store');
$session->start();

$controller = new AlumniBekerjaExcelImportController();
$files = glob(__DIR__ . '/../data-excel/tracer/*.xlsx');

foreach ($files as $path) {
    $upload = new UploadedFile($path, basename($path), null, null, true);

    $req = Request::create('/alumni-bekerja/import-excel/preview', 'POST', [], [], ['file' => $upload]);
    $req->setLaravelSession($session);
    app()->instance('request', $req);

    try {
        $resp = $controller->preview($req);
    } catch (Illuminate\Validation\ValidationException $e) {
        echo basename($path) . " GAGAL validasi: " . json_encode($e->errors()) . PHP_EOL;
        continue;
    }

    $rows = session('alumni_excel_import_data');
    printf("%-48s preview: %d baris\n", basename($path), is_array($rows) ? count($rows) : 0);

    $req2 = Request::create('/alumni-bekerja/import-excel/store', 'POST');
    $req2->setLaravelSession($session);
    app()->instance('request', $req2);

    $controller->store();
    echo '   store: ' . session('success') . PHP_EOL;
}

echo PHP_EOL . 'DB alumni_bekerja npsn 30403017 = '
    . DB::table('alumni_bekerja')->where('npsn', '30403017')->count() . PHP_EOL;

echo 'per tahun lulus: ' . json_encode(
    DB::table('alumni_bekerja')->where('npsn', '30403017')
        ->selectRaw('tahun_lulus, COUNT(*) c')->groupBy('tahun_lulus')
        ->orderBy('tahun_lulus')->pluck('c', 'tahun_lulus')->all()
) . PHP_EOL;