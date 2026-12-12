<?php
// Uji mesin impor sheet dapodik: baca + simpan semua sheet, laporkan angka nyata.
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Support\DapodikSheetImporter;
use App\Support\DapodikSheetRegistry;
use Illuminate\Support\Facades\DB;

$npsn = '30403017';
$files = [
    'sekolah' => __DIR__ . '/../data-excel/incoming/sekolah_2026-09-26.xlsx',
    'profil' => __DIR__ . '/../data-excel/incoming/profil_2026-09-26.xlsx',
];

$fail = 0;
foreach ($files as $kind => $path) {
    echo str_repeat('=', 66) . PHP_EOL . "FILE $kind: " . basename($path) . PHP_EOL;

    foreach (DapodikSheetRegistry::forFile($kind) as $slug) {
        $def = DapodikSheetRegistry::get($slug);
        try {
            $read = DapodikSheetImporter::read($path, $slug);
            $saved = DapodikSheetImporter::replace($slug, $npsn, $read['rows']);
            $inDb = DB::table($def['table'])->where('npsn', $npsn)->count();
            $rawOk = DB::table($def['table'])->where('npsn', $npsn)->whereNotNull('raw_json')->count();

            printf(
                "  %-22s sheet=%-26s cocok=%-2d valid=%-4d error=%-3d simpan=%-4d db=%-4d raw=%d\n",
                $def['label'], mb_substr($read['sheet'], 0, 26), $read['matched'],
                count($read['rows']), count($read['errors']), $saved, $inDb, $rawOk
            );

            if ($inDb !== $saved) {
                echo "    !! jumlah DB tidak sama dengan yang disimpan\n";
                $fail++;
            }
            if ($saved > 0 && $rawOk < $saved) {
                echo "    !! ada baris tanpa raw_json\n";
                $fail++;
            }
            if (!empty($read['errors'])) {
                $first = $read['errors'][0];
                echo '    contoh error baris ' . $first['line'] . ': kurang ' . implode(',', $first['missing']) . PHP_EOL;
            }
        } catch (\Throwable $e) {
            echo "  {$def['label']}: GAGAL — " . $e->getMessage() . PHP_EOL;
            $fail++;
        }
    }
}

echo str_repeat('=', 66) . PHP_EOL;
echo $fail === 0 ? "SEMUA SHEET OK" : "ADA $fail MASALAH";
echo PHP_EOL;
