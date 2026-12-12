<?php
// Deteksi sel berwarna di semua sheet file sekolah.
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$path = __DIR__ . '/../data-excel/incoming/sekolah_2026-09-26_warna.xlsx';

$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(false); // wajib: style harus ikut terbaca
$book = $reader->load($path);

foreach ($book->getSheetNames() as $name) {
    $sheet = $book->getSheetByName($name);
    $maxRow = $sheet->getHighestRow();
    $maxCol = Coordinate::columnIndexFromString($sheet->getHighestColumn());

    // cari baris header = baris dengan teks terbanyak di 10 baris pertama
    $headerRow = 1;
    $best = 0;
    for ($r = 1; $r <= min(10, $maxRow); $r++) {
        $n = 0;
        for ($c = 1; $c <= $maxCol; $c++) {
            $v = trim((string) $sheet->getCell([$c, $r])->getValue());
            if ($v !== '') {
                $n++;
            }
        }
        if ($n > $best) {
            $best = $n;
            $headerRow = $r;
        }
    }

    $perKolom = [];
    $warna = [];
    $contoh = [];

    for ($r = 1; $r <= $maxRow; $r++) {
        for ($c = 1; $c <= $maxCol; $c++) {
            $fill = $sheet->getCell([$c, $r])->getStyle()->getFill();
            if (!$fill || $fill->getFillType() !== Fill::FILL_SOLID) {
                continue;
            }
            $rgb = strtoupper((string) $fill->getStartColor()->getRGB());
            if ($rgb === '' || $rgb === 'FFFFFF' || $rgb === '000000') {
                continue;
            }
            $warna[$rgb] = ($warna[$rgb] ?? 0) + 1;
            $perKolom[$c] = ($perKolom[$c] ?? 0) + 1;
            if (count($contoh) < 3) {
                $contoh[] = Coordinate::stringFromColumnIndex($c) . $r
                    . ' rgb=' . $rgb
                    . ' isi=' . mb_substr(trim((string) $sheet->getCell([$c, $r])->getValue()), 0, 26);
            }
        }
    }

    echo str_repeat('=', 74) . PHP_EOL;
    printf("SHEET: %s | baris=%d kolom=%d | header=r%d\n", $name, $maxRow, $maxCol, $headerRow);

    if ($perKolom === []) {
        echo "  (tidak ada sel berwarna)" . PHP_EOL;
        continue;
    }

    echo '  warna: ' . json_encode($warna) . PHP_EOL;
    ksort($perKolom);
    foreach ($perKolom as $c => $n) {
        $huruf = Coordinate::stringFromColumnIndex($c);
        $header = trim((string) $sheet->getCell([$c, $headerRow])->getValue());
        printf("    [%s] %-30s %d sel\n", $huruf, mb_substr($header !== '' ? $header : '(tanpa header)', 0, 30), $n);
    }
    echo '  contoh: ' . implode(' | ', $contoh) . PHP_EOL;
}

$book->disconnectWorksheets();