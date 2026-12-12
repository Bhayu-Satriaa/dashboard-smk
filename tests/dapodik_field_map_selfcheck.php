<?php
// Uji pemetaan kolom peserta didik (header 2 tingkat) memakai ALIASES dari controller asli.
require __DIR__ . '/../vendor/autoload.php';

use App\Http\Controllers\PesertaDidikAktifExcelImportController;
use App\Support\DapodikExcel;

$ref = new ReflectionClass(PesertaDidikAktifExcelImportController::class);
$aliases = $ref->getConstant('ALIASES');

$path = __DIR__ . '/../data-excel/daftar_pd-SMK NEGERI 7 SAMARINDA-2026-06-15 16_50_45 (2).xlsx';
$sheet = DapodikExcel::load($path)->getActiveSheet();

$layout = DapodikExcel::layout($sheet, $aliases);
$map = DapodikExcel::map($layout['headers'], $aliases);
$rows = $sheet->toArray();

$checks = ['nama', 'nisn', 'rombel', 'ayah_nama', 'ayah_nik', 'ibu_nama', 'wali_nama', 'bank', 'no_rekening'];
$fail = 0;

foreach ($checks as $field) {
    if (!isset($map[$field])) {
        echo "MISSING alias: $field\n";
        $fail++;
    }
}

$first = $rows[$layout['dataRow']];
$scan = 40; // cari nilai non-kosong di beberapa baris pertama

foreach ($checks as $field) {
    $idx = $map[$field] ?? null;
    $val = '(tidak terpetakan)';

    if ($idx !== null) {
        $val = '(kosong di ' . $scan . ' baris pertama)';
        for ($i = $layout['dataRow']; $i < min($layout['dataRow'] + $scan, count($rows)); $i++) {
            $candidate = trim((string) ($rows[$i][$idx] ?? ''));
            if ($candidate !== '') {
                $val = $candidate;
                break;
            }
        }
    }

    printf("%-14s -> kolom %-3s = %s\n", $field, $idx ?? '-', $val);

    if ($idx === null || str_starts_with($val, '(kosong') || str_starts_with($val, '(tidak')) {
        $fail++;
    }
}

// pastikan jumlah field terpetakan mendekati total alias
printf("\nterpetakan %d dari %d field\n", count($map), count($aliases));
echo $fail === 0 ? "PEMETAAN OK\n" : "$fail MASALAH\n";
exit($fail === 0 ? 0 : 1);
