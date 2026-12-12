<?php
// Uji deteksi header DapodikExcel terhadap file asli dapodik.
require __DIR__ . '/../vendor/autoload.php';

use App\Support\DapodikExcel;
use PhpOffice\PhpSpreadsheet\IOFactory;

$base = __DIR__ . '/../';

$pkl = [
    'nama_industri' => ['Nama DUDI'],
    'nama_peserta' => ['Nama Siswa'],
    'rombel' => ['Rombel Siswa'],
    'tanggal_mulai' => ['Tanggal Mulai'],
    'tanggal_selesai' => ['Tanggal Selesai'],
    'pembimbing_1' => ['Nama Pembimbing I'],
    'pembimbing_2' => ['Nama Pembimbing II'],
];

$ind = [
    'nama_industri' => ['Nama'],
    'bidang_usaha' => ['Bidang Usaha'],
    'alamat' => ['Alamat'],
    'kelurahan' => ['Desa Kelurahan'],
    'kecamatan' => ['Kecamatan/ Kabupaten'],
    'telepon' => ['No Telpon'],
    'email' => ['Email'],
];

$pd = [
    'nama' => ['Nama'],
    'nipd' => ['NIPD'],
    'jk' => ['JK'],
    'nisn' => ['NISN'],
    'tempat_lahir' => ['Tempat Lahir'],
    'tanggal_lahir' => ['Tanggal Lahir'],
    'nik' => ['NIK'],
    'rombel' => ['Rombel Saat Ini'],
    'ayah_nama' => ['Data Ayah Nama'],
    'ayah_nik' => ['Data Ayah NIK'],
    'ibu_nama' => ['Data Ibu Nama'],
    'wali_nik' => ['Data Wali NIK'],
    'bank' => ['Bank'],
    'no_rekening' => ['Nomor Rekening Bank'],
];

$cases = [
    ['data-excel/sekolah_smk_-SMK NEGERI 7 SAMARINDA-2026-06-15 16_36_41.xlsx', 'Praktek Industri', $pkl],
    ['sekolah_smk_-SMK NEGERI 7 SAMARINDA-2026-09-26 19_20_42 (1).xlsx', 'Praktek Industri', $pkl],
    ['data-excel/sekolah_smk_-SMK NEGERI 7 SAMARINDA-2026-06-15 16_36_41.xlsx', 'Relasi DUDI', $ind],
    ['sekolah_smk_-SMK NEGERI 7 SAMARINDA-2026-09-26 19_20_42 (1).xlsx', 'Relasi DUDI', $ind],
    ['data-excel/daftar_pd-SMK NEGERI 7 SAMARINDA-2026-06-15 16_50_45 (2).xlsx', null, $pd],
    ['daftar_pd-SMK NEGERI 7 SAMARINDA-2026-04-21 09_57_05 (1).xlsx', null, $pd],
];

$fail = 0;
foreach ($cases as [$file, $sheetName, $aliases]) {
    $path = $base . $file;
    $sheet = $sheetName ? DapodikExcel::sheet($path, [$sheetName]) : DapodikExcel::load($path)->getActiveSheet();

    if (!$sheet) {
        echo "FAIL sheet tidak ketemu: $file [$sheetName]\n";
        $fail++;
        continue;
    }

    $layout = DapodikExcel::layout($sheet, $aliases);
    $map = DapodikExcel::map($layout['headers'], $aliases);
    $missing = DapodikExcel::missing($map, array_keys($aliases));
    $rows = $sheet->toArray();
    $dataCount = 0;
    for ($i = $layout['dataRow']; $i < count($rows); $i++) {
        if (isset($map['nama_peserta']) || isset($map['nama_industri']) || isset($map['nama'])) {
            $key = $map['nama_peserta'] ?? $map['nama_industri'] ?? $map['nama'];
            if (trim((string) ($rows[$i][$key] ?? '')) !== '') {
                $dataCount++;
            }
        }
    }

    $label = basename($file) . ' [' . ($sheetName ?? $sheet->getTitle()) . ']';
    printf("%-70s header=r%d data=r%d matched=%d rows=%d %s\n",
        $label, $layout['headerRow'] + 1, $layout['dataRow'] + 1,
        $layout['matched'], $dataCount,
        $missing ? 'MISSING: ' . implode(',', $missing) : 'OK'
    );

    if ($missing || $dataCount === 0) {
        $fail++;
    }
}

echo $fail === 0 ? "\nSEMUA OK\n" : "\n$fail GAGAL\n";
exit($fail === 0 ? 0 : 1);
