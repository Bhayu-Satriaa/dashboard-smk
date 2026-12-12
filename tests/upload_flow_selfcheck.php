<?php
// Uji alur unggah nyata: POST file -> preview -> store, lewat controller.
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

$files = [
    'sekolah' => __DIR__ . '/../data-excel/incoming/sekolah_2026-09-26.xlsx',
    'profil' => __DIR__ . '/../data-excel/incoming/profil_2026-09-26.xlsx',
];

foreach ($files as $kind => $path) {
    $upload = new UploadedFile($path, basename($path), null, null, true);
    $request = Request::create('/import/' . $kind, 'POST', [], [], ['file' => $upload]);
    $request->setLaravelSession(app('session.store'));
    app()->instance('request', $request);

    $controller = new DapodikModuleController();

    try {
        $view = $controller->importPreview($request, $kind);
        $data = $view->getData();
        echo "PREVIEW {$kind}: file=" . $data['file'] . PHP_EOL;
        foreach ($data['results'] as $r) {
            if ($r['ok']) {
                printf("  %-22s sheet=%-24s valid=%-4d error=%-3d lama=%d\n", $r['label'], $r['sheet'], $r['valid'], $r['errors'], $r['old']);
            } else {
                printf("  %-22s GAGAL: %s\n", $r['label'], mb_substr($r['message'], 0, 90));
            }
        }
    } catch (\Throwable $e) {
        echo "PREVIEW {$kind} GAGAL: " . $e->getMessage() . PHP_EOL;
        continue;
    }

    try {
        $response = $controller->importStore($kind);
        echo "  STORE: " . session('success') . PHP_EOL;
    } catch (\Throwable $e) {
        echo "  STORE GAGAL: " . $e->getMessage() . PHP_EOL;
    }
}

echo PHP_EOL . "HASIL DI DB:" . PHP_EOL;
foreach ([
    'Data Industri' => 'data_industri',
    'MoU' => 'mou_kerjasama',
    'PKL' => 'peserta_didik_pkl',
    'Kompetensi' => 'kompetensi_keahlian',
    'Unit Produksi' => 'unit_produksi_tefa',
    'PTK' => 'dapodik_ptk',
    'Rombel' => 'dapodik_rombel',
    'Blockgrant' => 'dapodik_blockgrant',
    'Profil' => 'dapodik_profil',
] as $label => $table) {
    printf("  %-16s %d baris\n", $label, DB::table($table)->where('npsn', '30403017')->count());
}
