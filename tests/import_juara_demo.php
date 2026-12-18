<?php
/**
 * Impor 124 baris DAFTAR_JUARA_2020-2026.xlsx ke prestasi_siswa (snapshot SQLite).
 * - peringkat -> juara (1/2/3/4, "juara i" dst, harapan 1)
 * - tingkat -> TINGKAT (KOTA/KOA -> Kota, PROVINSI, NASIONAL, INTERNASIONAL, kosong -> Kota?)
 * - kategori ditebak dari nama lomba (akademik vs non-akademik)
 */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

if (!getenv('IMPORT_TARGET_ENV')) {
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => __DIR__ . '/../database/demo.sqlite']);
    Illuminate\Support\Facades\DB::purge('sqlite');
}

$npsn = '30403017';
$data = json_decode(file_get_contents(__DIR__ . '/../database/juara_parsed.json'), true);

function mapTingkat(string $t): string
{
    $t = strtoupper(trim($t));
    return match (true) {
        $t === 'NASIONAL' => 'Nasional',
        $t === 'INTERNASIONAL' => 'Internasional',
        $t === 'PROVINSI' => 'Provinsi',
        str_contains($t, 'KOTA') || str_contains($t, 'KOA') || $t === '' => 'Kota',
        default => 'Kab/Kota',
    };
}

function mapJuara(string $p): string
{
    $p = strtolower(trim(preg_replace('/\s+/', ' ', $p)));
    if ($p === '') return 'Finalis';
    $p = str_replace(['juara ', ' '], '', $p);
    $map = ['i' => '1', 'ii' => '2', 'iii' => '3', 'iv' => '4', '1' => '1', '2' => '2', '3' => '3', '4' => '4'];
    if (isset($map[$p])) {
        return 'Juara ' . $map[$p];
    }
    if (str_starts_with($p, 'harapan')) {
        return 'Harapan ' . (preg_replace('/\D/', '', $p) ?: '1');
    }
    return 'Finalis';
}

function mapKategori(string $lomba): string
{
    $l = strtolower($lomba);
    // LKS = Lomba Kompetensi Siswa (bidang keahlian) -> akademik/teknis, walau nama bidannya 'desain'
    $lks = ['lks', 'web technolog', 'desain laman', 'teknologi desain grafis', 'graphic design'];
    foreach ($lks as $k) {
        if (str_contains($l, $k)) return 'Akademik';
    }
    $nonAkademik = ['futsal', 'voli', 'basket', 'sepak', 'bola', 'atletik', 'renang', 'silat', 'karate', 'taekwondo',
        'pencak', 'senam', 'lari', 'catur', 'e-sport', 'esport', 'bridge', 'photography', 'foto', 'film', 'video',
        'poster', 'desain', 'animasi', 'kriya', 'puisi', 'musik', 'band', 'vokal', 'tari', 'seni', 'teater', 'kuliner',
        'kewirausahaan', 'wirausaha', 'masak', 'fashion', 'game', 'manga', 'komik'];
    foreach ($nonAkademik as $k) {
        if (str_contains($l, $k)) return 'Non-akademik';
    }
    $akademik = ['lks', 'olimpiade', 'osn', 'cerdas', 'cermat', 'sains', 'matematika', 'fisika', 'kimia', 'biologi',
        'informatika', 'robotik', 'debate', 'debat', 'english', 'bahasa', 'novel', 'essay', 'esai', 'karya tulis', 'kti'];
    foreach ($akademik as $k) {
        if (str_contains($l, $k)) return 'Akademik';
    }
    return 'Akademik';
}

Illuminate\Support\Facades\DB::table('prestasi_siswa')->where('npsn', $npsn)->delete();

$tingkatCount = [];
$juaraCount = [];
$katCount = [];
foreach ($data as $d) {
    $tingkat = mapTingkat($d['tingkat'] ?? '');
    $juara = mapJuara($d['peringkat'] ?? '');
    $kategori = mapKategori($d['lomba'] ?? '');

    $tingkatCount[$tingkat] = ($tingkatCount[$tingkat] ?? 0) + 1;
    $juaraCount[$juara] = ($juaraCount[$juara] ?? 0) + 1;
    $katCount[$kategori] = ($katCount[$kategori] ?? 0) + 1;

    Illuminate\Support\Facades\DB::table('prestasi_siswa')->insert([
        'npsn' => $npsn,
        'kategori' => $kategori,
        'nama_siswa' => mb_substr($d['nama'] ?: '-', 0, 255),
        'nama_lomba' => mb_substr($d['lomba'] ?: '-', 0, 255),
        'penyelenggara' => mb_substr($d['penyelenggara'] ?: '', 0, 255) ?: null,
        'hadiah' => mb_substr($d['hadiah'] ?: '', 0, 255) ?: null,
        'tingkat_lomba' => $tingkat,
        'juara' => $juara,
        'tahun' => $d['tahun'] ?: null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}
echo "inserted: " . count($data) . "\n";
echo "tingkat: " . json_encode($tingkatCount) . "\n";
echo "juara: " . json_encode($juaraCount) . "\n";
echo "kategori: " . json_encode($katCount) . "\n";
echo "total di db: " . Illuminate\Support\Facades\DB::table('prestasi_siswa')->where('npsn', $npsn)->count() . "\n";
