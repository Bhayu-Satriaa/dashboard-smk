<?php
require __DIR__ . '/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__ . '/../data-excel/incoming/sekolah_2026-09-26.xlsx';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$book = $reader->load($path);

foreach ($book->getAllSheets() as $sheet) {
    echo "=== {$sheet->getTitle()} ===\n";
    $rows = $sheet->toArray(null, true, false, false);
    foreach (array_slice($rows, 0, 7) as $i => $r) {
        $cells = array_map(fn ($c) => trim((string) $c), array_slice($r, 0, 16));
        echo "  [$i] " . implode(' | ', $cells) . "\n";
    }
    echo "\n";
}
