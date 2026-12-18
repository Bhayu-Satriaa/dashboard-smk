<?php
require __DIR__ . '/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__ . '/../data-excel/incoming/DAFTAR_JUARA_2020-2026.xlsx';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$book = $reader->load($path);
$sheet = $book->getSheet(0);
$rows = $sheet->toArray(null, true, false, false);

// Tidak pakai resolusi merge PhpSpreadsheet: sel kosong pada kolom LOMBA/PERINGKAT
// adalah lanjutan sel di atasnya (merge C29:C30, C56:C57, dst) -> isi turun (fill-down).
$cell = fn (array $r, int $excelRow, string $col): string
    => trim((string) ($r[\PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($col) - 1] ?? ''));

$prevLomba = '';
$prevPeringkat = '';
$prevPenyelenggara = '';

$tahun = null;
$out = [];
foreach ($rows as $i => $r) {
    $excelRow = $i + 1;
    $c = array_map(fn ($x) => trim((string) $x), $r);
    $first = $cell($r, $excelRow, 'A');

    // baris tahun: sel A kosong, sel B = 20xx
    $cariTahun = null;
    foreach ($c as $x) {
        if (preg_match('/^(20\d{2})$/', $x)) { $cariTahun = $x; break; }
    }
    if ($cariTahun && ($first === '' || !is_numeric($first))) {
        $tahun = $cariTahun;
        $prevLomba = '';
        $prevPeringkat = '';
        $prevPenyelenggara = '';
        continue;
    }
    if (preg_match('/DAFTAR PRESTASI/i', implode(' ', $c))) continue;
    if (strtoupper($first) === 'NO') continue;
    if ($first === '' && trim(implode('', $c)) === '') continue;

    $nama = $cell($r, $excelRow, 'B');
    $lomba = $cell($r, $excelRow, 'C');
    if ($nama === '' && $lomba === '') continue;

    // Lewati baris catatan/tautan (bukan prestasi): "link foto ..." dan URL
    if (preg_match('/^https?:\/\//i', $nama) || stripos($nama, 'link foto') === 0) continue;

    $peringkat = $cell($r, $excelRow, 'E');
    $penyelenggara = $cell($r, $excelRow, 'D');

    // Sel kosong karena merge dengan baris di atas -> ikut nilai baris sebelumnya
    if ($lomba === '' && $prevLomba !== '') {
        $lomba = $prevLomba;
        if ($peringkat === '') $peringkat = $prevPeringkat;
        if ($penyelenggara === '') $penyelenggara = $prevPenyelenggara;
    }

    if ($lomba !== '') $prevLomba = $lomba;
    if ($peringkat !== '') $prevPeringkat = $peringkat;
    if ($penyelenggara !== '') $prevPenyelenggara = $penyelenggara;

    // Tanpa lomba & tanpa peringkat = bukan data prestasi
    if ($lomba === '' && $peringkat === '') continue;

    $base = [
        'tahun' => $tahun,
        'nama' => $nama,
        'lomba' => $lomba,
        'penyelenggara' => $penyelenggara,
        'peringkat' => $peringkat,
        'tingkat' => strtoupper($cell($r, $excelRow, 'F')),
        'hadiah' => $cell($r, $excelRow, 'G'),
    ];

    // Satu sel nama berisi tim ("FADLI S.SI DAN M RAFIYANNUR") -> pecah jadi baris per siswa
    if (preg_match('/^(.+?)\s+DAN\s+(.+)$/i', $nama, $m)) {
        foreach ([$m[1], $m[2]] as $nm) {
            $out[] = array_merge($base, ['nama' => trim($nm)]);
        }
        continue;
    }

    $out[] = $base;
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

$kosong = array_filter($out, fn ($x) => $x['lomba'] === '' || $x['lomba'] === '-');
echo "lomba kosong: " . count($kosong) . "\n";
foreach ($kosong as $x) echo '  - ' . $x['nama'] . ' | ' . $x['lomba'] . ' | ' . $x['tahun'] . "\n";

file_put_contents(__DIR__ . '/../database/juara_parsed.json', json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "tersimpan: database/juara_parsed.json\n";
