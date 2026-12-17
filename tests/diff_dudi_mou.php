<?php
/** Bandingkan nama mitra: sheet Relasi DUDI (224) vs MoU Kerjasama (226) — cari selisih 2. */
require __DIR__ . '/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$path = __DIR__ . '/../data-excel/incoming/sekolah_2026-09-26.xlsx';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$book = $reader->load($path);

function ambil($book, string $sheet, int $colNama, int $headerRow = 5): array
{
    $rows = $book->getSheetByName($sheet)->toArray(null, true, false, false);
    $out = [];
    for ($i = $headerRow + 1; $i < count($rows); $i++) {
        $nama = trim((string) ($rows[$i][$colNama] ?? ''));
        if ($nama !== '') $out[] = $nama;
    }
    return $out;
}

$dudi = ambil($book, 'Relasi DUDI', 1);
$mou = ambil($book, 'MoU Kerjasama', 2);
printf("Relasi DUDI: %d baris\nMoU Kerjasama: %d baris\n", count($dudi), count($mou));

$norm = fn ($s) => strtoupper(preg_replace('/\s+/', ' ', trim($s)));
$dn = array_map($norm, $dudi);
$mn = array_map($norm, $mou);

$dCount = array_count_values($dn);
$mCount = array_count_values($mn);
$dDup = array_filter($dCount, fn ($n) => $n > 1);
$mDup = array_filter($mCount, fn ($n) => $n > 1);
echo "\nDUPLIKAT nama di DUDI: " . json_encode($dDup) . "\n";
echo "DUPLIKAT nama di MoU: " . json_encode($mDup) . "\n";

$hanyaMou = array_values(array_diff(array_unique($mn), array_unique($dn)));
$hanyaDudi = array_values(array_diff(array_unique($dn), array_unique($mn)));
echo "\nNama unik: DUDI=" . count(array_unique($dn)) . " MoU=" . count(array_unique($mn)) . "\n";
echo "Hanya di MoU: " . json_encode($hanyaMou, JSON_UNESCAPED_UNICODE) . "\n";
echo "Hanya di DUDI: " . json_encode($hanyaDudi, JSON_UNESCAPED_UNICODE) . "\n";

// Kalau ada duplikat di MoU, tunjuk barisnya (nomor mou)
if ($mDup) {
    $rows = $book->getSheetByName('MoU Kerjasama')->toArray(null, true, false, false);
    echo "\nBaris duplikat di MoU Kerjasama:\n";
    for ($i = 6; $i < count($rows); $i++) {
        $n = $norm((string) ($rows[$i][2] ?? ''));
        if (isset($mDup[$n])) {
            printf("  dampingi baris %d: %s | nomor=%s | mulai=%s | selesai=%s | jenis=%s\n",
                $i + 1, $rows[$i][2], $rows[$i][3] ?? '', $rows[$i][5] ?? '', $rows[$i][6] ?? '', $rows[$i][1] ?? '');
        }
    }
}
