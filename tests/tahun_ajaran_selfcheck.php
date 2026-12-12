<?php
// Uji impor per tahun ajaran: unggah tahun sama = ganti, tahun beda = tambah.
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Support\DapodikSheetImporter;
use App\Support\DapodikSheetRegistry;
use Illuminate\Support\Facades\DB;

$npsn = '30403017';
$path = __DIR__ . '/../data-excel/incoming/sekolah_2026-09-26.xlsx';

$hitung = fn (string $table) => DB::table($table)->where('npsn', $npsn)
    ->selectRaw('tahun_ajaran, COUNT(*) c')->groupBy('tahun_ajaran')
    ->pluck('c', 'tahun_ajaran')->all();

echo "SEBELUM:\n";
print_r($hitung('data_industri'));

// 1. impor ke tahun ajaran lain
$r = DapodikSheetImporter::import($path, 'data-industri', $npsn, '2025/2026');
echo "impor 2025/2026 → {$r['saved']} baris\n";
echo "SETELAH TAMBAH TAHUN LAIN:\n";
print_r($hitung('data_industri'));

// 2. impor ulang tahun yang sama (harus ganti, bukan dobel)
$r = DapodikSheetImporter::import($path, 'data-industri', $npsn, '2025/2026');
echo "impor ulang 2025/2026 → {$r['saved']} baris\n";
echo "SETELAH IMPOR ULANG:\n";
print_r($hitung('data_industri'));

// 3. bersihkan tahun uji
DB::table('data_industri')->where('npsn', $npsn)->where('tahun_ajaran', '2025/2026')->delete();
echo "SETELAH BERSIHKAN:\n";
print_r($hitung('data_industri'));

$ok = $hitung('data_industri') === ['2026/2027' => 224];
echo $ok ? "OK: tahun lain tidak terganggu\n" : "GAGAL\n";
