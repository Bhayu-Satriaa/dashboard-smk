<?php
require __DIR__ . '/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__ . '/../data-excel/incoming/DAFTAR_JUARA_2020-2026.xlsx';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$book = $reader->load($path);
$sheet = $book->getSheet(0);
$rows = $sheet->toArray(null, true, false, false);

$tahun = null;
$out = [];
foreach ($rows as $i => $r) {
    $c = array_map(fn ($x) => trim((string) $x), $r);
    $first = $c[0] ?? '';

    // baris tahun: sel A kosong, sel B = 20xx
    $cariTahun = null;
    foreach ($c as $x) {
        if (preg_match('/^(20\d{2})$/', $x)) { $cariTahun = $x; break; }
    }
    if ($cariTahun && ($c[0] === '' || !is_numeric($c[0]))) {
        $tahun = $cariTahun;
        continue;
    }
    if (preg_match('/DAFTAR PRESTASI/i', implode(' ', $c))) continue;
    if (strtoupper($first) === 'NO') continue;
    if ($first === '' && trim(implode('', $c)) === '') continue;

    $no = $c[0] ?? '';
    $nama = $c[1] ?? '';
    $lomba = $c[2] ?? '';
    if ($nama === '' && $lomba === '') continue;

    $out[] = [
        'tahun' => $tahun,
        'nama' => $nama,
        'lomba' => $lomba,
        'penyelenggara' => $c[3] ?? '',
        'peringkat' => $c[4] ?? '',
        'tingkat' => strtoupper($c[5] ?? ''),
        'hadiah' => $c[6] ?? '',
    ];
}

echo "total data: " . count($out) . "\n";
echo "tanpa tahun: " . count(array_filter($out, fn ($x) => !$x['tahun'])) . "\n";
$perTahun = [];
foreach ($out as $x) { $perTahun[$x['tahun'] ?? '?'] = ($perTahun[$x['tahun'] ?? '?'] ?? 0) + 1; }
ksort($perTahun);
echo "per tahun: " . json_encode($perTahun) . "\n";

$tingkat = [];
$peringkat = [];
foreach ($out as $x) {
    $tingkat[$x['tingkat']] = ($tingkat[$x['tingkat']] ?? 0) + 1;
    $k = preg_replace('/\s+/', ' ', mb_strtolower($x['peringkat']));
    $peringkat[$k] = ($peringkat[$k] ?? 0) + 1;
}
arsort($tingkat); arsort($peringkat);
echo "tingkat: " . json_encode($tingkat) . "\n";
echo "peringkat: " . json_encode($peringkat) . "\n";

file_put_contents(__DIR__ . '/../database/juara_parsed.json', json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "tersimpan: database/juara_parsed.json\n";
foreach (array_slice($out, 0, 5) as $x) echo json_encode($x, JSON_UNESCAPED_UNICODE) . "\n";
