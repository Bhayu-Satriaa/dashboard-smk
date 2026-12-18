<?php
/** Uji: tahun pelajaran PKL ikut tahun ajaran impor, bukan tahun tanggal mulai. */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Support\DapodikSheetRegistry;

$gagal = 0;
$ok = function (string $label, bool $cond) use (&$gagal) {
    echo ($cond ? 'OK   ' : 'GAGAL') . " {$label}\n";
    if (! $cond) $gagal++;
};

$row = ['tanggal_mulai' => '2023-07-03', 'tanggal_selesai' => '2023-10-15', 'rombel' => 'XII TJKT 1'];
$out = DapodikSheetRegistry::pklDerived($row, '2026/2027');
$ok("TA 2026/2027: tahun_pelajaran = 2026 (bukan 2023)", $out['tahun_pelajaran'] === 2026);
$ok("TA 2026/2027: status tidak 'Selesai' walau tanggal selesai 2023", $out['status'] !== 'Selesai');
$out2 = DapodikSheetRegistry::pklDerived($row, '2023/2024');
$ok("TA 2023/2024: tahun_pelajaran = 2023", $out2['tahun_pelajaran'] === 2023);
$ok("TA 2023/2024: status 'Selesai'", $out2['status'] === 'Selesai');

$out3 = DapodikSheetRegistry::pklDerived(['tanggal_mulai' => '2026-07-10', 'tanggal_selesai' => null, 'rombel' => 'XI TJKT 2'], '2026/2027');
$ok("TA 2026/2027 mulai baru: status Sedang Berjalan", $out3['status'] === 'Sedang Berjalan');
$ok("kelas XII TJKT 1 -> XII, konsentrasi TJKT", $out['kelas'] === 'XII');

echo $gagal === 0 ? "SEMUA OK\n" : "GAGAL: {$gagal}\n";
exit($gagal === 0 ? 0 : 1);
