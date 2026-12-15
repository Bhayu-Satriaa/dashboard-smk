<?php
require __DIR__ . '/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__ . '/../data-excel/incoming/DAFTAR_JUARA_2020-2026.xlsx';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$book = $reader->load($path);
$sheet = $book->getSheet(0);
$rows = $sheet->toArray(null, true, false, false);
printf("TOTAL baris=%d kolom=%d\n", count($rows), count($rows[0] ?? []));

$tahun = null;
$perTahun = [];
$tingkat = [];
$periode = [];
$contoh = [];
foreach ($rows as $i => $r) {
    $c = array_map(fn ($x) => trim((string) $x), $r);
    $first = $c[0] ?? '';
    if ($first !== '' && preg_match('/^(20\d{2})$/', $first)) {
        $tahun = $first;
        $periode[$tahun] = 0;
        continue;
    }
    if (preg_match('/^DAFTAR PRESTASI/i', $first)) continue;
    if (strtoupper($first) === 'NO') continue;
    if ($first === '' && implode('', $c) === '') continue;

    $lomba = $c[2] ?? '';
    $nama = $c[1] ?? '';
    if ($nama === '' && $lomba === '') continue;

    $perTahun[$tahun ?? '?'] = ($perTahun[$tahun ?? '?'] ?? 0) + 1;
    $tk = strtoupper($c[5] ?? '');
    $tingkat[$tk] = ($tingkat[$tk] ?? 0) + 1;
    $contoh[] = sprintf('%s | %s | %s | %s | %s | %s | %s', $tahun, $c[0], $nama, $lomba, $c[3] ?? '', $c[4] ?? '', $tk);
}
echo "PER TAHUN: " . json_encode($perTahun) . "\n";
echo "TINGKAT: " . json_encode($tingkat) . "\n";
echo "TOTAL BARIS DATA: " . count($contoh) . "\n\n";
foreach (array_slice($contoh, 0, 6) as $x) echo $x . "\n";
echo "...\n";
foreach (array_slice($contoh, -6) as $x) echo $x . "\n";
