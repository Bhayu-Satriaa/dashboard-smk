<?php
// Deteksi sel berwarna (highlight) di file daftar_pd.
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__ . '/../data-excel/incoming/daftar_pd_2026-12-10_warna.xlsx';

// WAJIB tanpa readDataOnly agar style ikut terbaca
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(false);
$book = $reader->load($path);
$sheet = $book->getSheet(0);

echo 'Sheet: ' . $sheet->getTitle() . PHP_EOL;
echo 'Dimensi: ' . $sheet->calculateWorksheetDimension() . PHP_EOL;

$highestRow = $sheet->getHighestRow();
$highestCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($sheet->getHighestColumn());
printf("baris=%d kolom=%d\n\n", $highestRow, $highestCol);

$warna = [];      // warna => jumlah
$perKolom = [];   // kolom => jumlah
$perBaris = [];   // baris => jumlah
$contoh = [];

for ($r = 1; $r <= $highestRow; $r++) {
    for ($c = 1; $c <= $highestCol; $c++) {
        $cell = $sheet->getCell([$c, $r]);
        $fill = $cell->getStyle()->getFill();
        if (!$fill || $fill->getFillType() !== \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID) {
            continue;
        }
        $rgb = $fill->getStartColor()->getRGB();
        if (!$rgb || strtoupper($rgb) === 'FFFFFF' || strtoupper($rgb) === '000000') {
            continue;
        }
        $key = strtoupper($rgb);
        $warna[$key] = ($warna[$key] ?? 0) + 1;
        $perKolom[$c] = ($perKolom[$c] ?? 0) + 1;
        $perBaris[$r] = ($perBaris[$r] ?? 0) + 1;
        if (count($contoh) < 10) {
            $contoh[] = $cell->getCoordinate() . ' rgb=' . $key . ' isi=' . mb_substr(trim((string) $cell->getValue()), 0, 24);
        }
    }
}

echo "WARNA TERPAKAI:" . PHP_EOL;
arsort($warna);
foreach ($warna as $rgb => $n) {
    printf("  %s : %d sel\n", $rgb, $n);
}

echo PHP_EOL . "PER KOLOM (kolom => jumlah sel berwarna):" . PHP_EOL;
ksort($perKolom);
foreach ($perKolom as $c => $n) {
    $huruf = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
    $header = trim((string) $sheet->getCell([$c, 5])->getValue());
    printf("  [%s] %-32s %d\n", $huruf, mb_substr($header, 0, 32), $n);
}

echo PHP_EOL . "PER BARIS (10 teratas):" . PHP_EOL;
arsort($perBaris);
$i = 0;
foreach ($perBaris as $r => $n) {
    printf("  baris %d : %d sel\n", $r, $n);
    if (++$i >= 10) {
        break;
    }
}

echo PHP_EOL . "CONTOH:" . PHP_EOL;
foreach ($contoh as $c) {
    echo '  ' . $c . PHP_EOL;
}