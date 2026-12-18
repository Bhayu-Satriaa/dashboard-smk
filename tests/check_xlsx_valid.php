<?php
require __DIR__ . '/../vendor/autoload.php';

$rows = [
    [1, 'SDN 001 Samarinda', 'Samarinda', 3.5, '=bukan-formula'],
    [2, 'SMK Negeri 7', null, 0, 'teks & <xml> "kutip"'],
];
$path = App\Support\XlsxStream::write(['No', 'Nama', 'Kota', 'Nilai', 'Catatan'], $rows, 'Uji');
$book = PhpOffice\PhpSpreadsheet\IOFactory::load($path);
$sheet = $book->getActiveSheet();
echo "sheet={$sheet->getTitle()}\n";
echo 'A1=' . $sheet->getCell('A1')->getValue() . ' B2=' . $sheet->getCell('B2')->getValue() . ' E2=' . $sheet->getCell('E2')->getValue() . "\n";
echo 'rows=' . $sheet->getHighestRow() . ' cols=' . $sheet->getHighestColumn() . "\n";
unlink($path);
echo "XLSX VALID\n";
