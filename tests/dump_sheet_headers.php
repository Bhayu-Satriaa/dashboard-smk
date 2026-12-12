<?php
// Dump header persis per sheet (1 atau 2 tingkat sesuai kenyataan file).
require __DIR__ . '/../vendor/autoload.php';

use App\Support\DapodikExcel;

$plan = [
    'sekolah_2026-09-26.xlsx' => [
        'Relasi DUDI' => [6, false],
        'MoU Kerjasama' => [6, false],
        'Praktek Industri' => [6, false],
        'Unit Produksi' => [6, false],
        'Kompetensi Keahlian' => [6, false],
    ],
    'profil_2026-09-26.xlsx' => [
        'PTK' => [5, true],
        'Rombongan Belajar' => [6, true],
        'Blockgrant' => [6, false],
    ],
];

$out = [];
foreach ($plan as $file => $sheets) {
    $path = __DIR__ . '/../data-excel/incoming/' . $file;
    foreach ($sheets as $sheetName => [$headerRow, $twoLevel]) {
        $sheet = DapodikExcel::load($path, [$sheetName])->getSheetByName($sheetName);
        $rows = $sheet->toArray(null, false, false, false);
        $h1 = $rows[$headerRow - 1] ?? [];
        $h2 = $twoLevel ? ($rows[$headerRow] ?? []) : null;
        $headers = DapodikExcel::effectiveHeaders($h1, $h2);
        $out[$sheetName] = array_values(array_filter(array_map('trim', $headers), fn ($h) => $h !== ''));
    }
}

echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
