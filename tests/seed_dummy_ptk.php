<?php
/**
 * Seed data dummy PTK (terpisah dari data real: kolom is_dummy = 1).
 *
 *   php tests/seed_dummy_ptk.php            -> isi 100.000 baris dummy (kalau belum ada)
 *   php tests/seed_dummy_ptk.php --hapus    -> hapus semua baris dummy (data real aman)
 *   php tests/seed_dummy_ptk.php 50000      -> jumlah baris lain
 *
 * Dummy disebar ke semua sekolah (108) di 10 kab/kota Kalimantan Timur.
 */
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

if (!Schema::hasColumn('dapodik_ptk', 'is_dummy')) {
    fwrite(STDERR, "Kolom is_dummy belum ada. Jalankan: php artisan migrate --force\n");
    exit(1);
}

$args = array_slice($argv, 1);

if (in_array('--hapus', $args, true)) {
    $n = DB::table('dapodik_ptk')->where('is_dummy', 1)->delete();
    echo "Dihapus {$n} baris dummy.\n";
    exit(0);
}

$target = 100000;
foreach ($args as $a) {
    if (ctype_digit((string) $a)) {
        $target = (int) $a;
    }
}

$sudah = DB::table('dapodik_ptk')->where('is_dummy', 1)->count();
if ($sudah >= $target) {
    echo "Sudah ada {$sudah} baris dummy (target {$target}) — tidak menambah.\n";
    exit(0);
}
$sisa = $target - $sudah;

$sekolah = DB::table('tabel_sekolah')->orderBy('NPSN')->pluck('NPSN')->all();
if ($sekolah === []) {
    fwrite(STDERR, "Tabel sekolah kosong.\n");
    exit(1);
}
$nSekolah = count($sekolah);

// Kamus nama Indonesia -> kombinasi besar (depan x tengah x belakang)
$depan = ['Ahmad', 'Muhammad', 'Andi', 'Abdul', 'Rizky', 'Dimas', 'Bagas', 'Fajar', 'Hendra', 'Bayu', 'Rudi', 'Agus', 'Bambang', 'Slamet', 'Joko', 'Eko', 'Wahyu', 'Arif', 'Nur', 'Siti', 'Dewi', 'Rina', 'Fitri', 'Indah', 'Putri', 'Lestari', 'Ayu', 'Sri', 'Ratna', 'Yuni', 'Dian', 'Wulan', 'Intan', 'Maya', 'Nadia', 'Salma', 'Aisyah', 'Hana', 'Rahma', 'Zahra', 'Iqbal', 'Farhan', 'Hafiz', 'Naufal', 'Rafi', 'Yusuf', 'Ilham', 'Arman', 'Taufik', 'Hidayat'];
$tengah = ['Pratama', 'Saputra', 'Nugraha', 'Wijaya', 'Kurniawan', 'Setiawan', 'Hidayat', 'Ramadhan', 'Maulana', 'Firdaus', 'Purnama', 'Sembiring', 'Wibowo', 'Susanto', 'Hakim', 'Gunawan', 'Haryanto', 'Rahman', 'Syahputra', 'Lestari', 'Anggraeni', 'Puspita', 'Permata', 'Sari', 'Dewi', 'Rizky', 'Aulia', 'Maharani', 'Kusuma', 'Utami', 'Wulandari', 'Novitasari', 'Purnamasari', 'Handayani', 'Fitriani'];
$belakang = ['Alfiansyah', 'Alamsyah', 'Hidayatullah', 'Nurhaliza', 'Prasetyo', 'Wicaksono', 'Syahputra', 'Ramadani', 'Fauzi', 'Kurniasih', 'Setiawan', 'Suryadi', 'Hakim', 'Maulana', 'Wijayanti', 'Nugroho', 'Purnomo', 'Santoso', 'Wibisono', 'Halim', 'Siregar', 'Lubis', 'Simanjuntak', 'Sinaga', 'Ginting', 'Situmorang', 'Hutapea', 'Manurung', 'Panjaitan', 'Sihombing', 'Pangaribuan', 'Napitupulu', 'Siregar', 'Rahmat', 'Zulkarnain'];

$tempat = ['Samarinda', 'Balikpapan', 'Bontang', 'Tenggarong', 'Sangatta', 'Sendawar', 'Tanah Grogot', 'Penajam', 'Ujoh Bilang', 'Berau', 'Tanjung Redeb', 'Tarakan', 'Pare-Pare', 'Banjarmasin', 'Makassar', 'Surabaya', 'Yogyakarta', 'Semarang'];
$status = ['PPPK' => 42, 'PNS' => 22, 'Guru Honor Sekolah' => 14, 'Tenaga Honor Sekolah' => 8, 'Honor Daerah TK.I Provinsi' => 10, 'PPPK Paruh Waktu' => 4];
$statusPool = [];
foreach ($status as $s => $b) {
    $statusPool = array_merge($statusPool, array_fill(0, $b, $s));
}
$mapel = ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Informatika', 'Pendidikan Agama Islam dan Budi Pekerti', 'Pendidikan Pancasila dan Kewarganegaraan', 'Sejarah Indonesia', 'PJOK', 'Seni Budaya', 'Fisika', 'Kimia', 'Biologi', 'Ekonomi', 'Akuntansi', 'Desain Komunikasi Visual', 'Animasi', 'Teknik Komputer dan Jaringan', 'Rekayasa Perangkat Lunak', 'Bimbingan dan Konseling/Konselor (BP/BK)', 'Praktek Kerja Lapangan', 'Teknik Grafika', 'Produk Kreatif dan Kewirausahaan', 'Dasar-Dasar Program Keahlian'];
$jurusan = ['Pendidikan Matematika', 'Pendidikan Bahasa Inggris', 'Pendidikan Informatika', 'Teknik Elektro', 'Manajemen', 'Akuntansi', 'Ilmu Komputer', 'Sastra Indonesia', 'Pendidikan Seni', 'Teknik Sipil', 'Pendidikan Jasmani', 'Biologi', 'Fisika', 'Bimbingan Konseling'];
$jenjangPool = ['S1', 'S1', 'S1', 'S2', 'D3', 'D4'];

mt_srand(20261217);
$now = date('Y-m-d H:i:s');
$tahun = '2026/2027';
$kolom = ['npsn', 'nama', 'nuptk', 'jk', 'tempat_lahir', 'tanggal_lahir', 'nip', 'status_kepegawaian', 'jenis_ptk', 'gelar_depan', 'gelar_belakang', 'jenjang', 'jurusan', 'sertifikasi', 'tmt_kerja', 'tugas_tambahan', 'mengajar', 'jam_tugas_tambahan', 'jjm', 'total_jjm', 'siswa', 'kompetensi', 'nik', 'jabatan_ptk', 'raw_json', 'tahun_ajaran', 'is_dummy', 'created_at', 'updated_at'];

$acakNik = function () {
    return '6472' . str_pad((string) mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
};

$batch = [];
$inserted = 0;
$start = microtime(true);

DB::beginTransaction();
for ($i = 0; $i < $sisa; $i++) {
    $idx = $sudah + $i;
    // sebar merata: putar sekolah -> semua kab/kota terisi seimbang
    $npsn = $sekolah[$idx % $nSekolah];
    $jk = mt_rand(1, 100) <= 52 ? 'L' : 'P';
    $jenis = mt_rand(1, 100) <= 70 ? 'Guru' : 'Tenaga Kependidikan';
    $st = $statusPool[array_rand($statusPool)];
    $nama = $depan[array_rand($depan)] . ' ' . $tengah[array_rand($tengah)] . ' ' . $belakang[array_rand($belakang)];
    $umur = mt_rand(24, 56);
    $lahir = mt_rand(1, 28);
    $bln = mt_rand(1, 12);
    $thn = 2026 - $umur;
    $isGuru = $jenis === 'Guru';
    $pegawai = in_array($st, ['PNS', 'PPPK', 'PPPK Paruh Waktu'], true);

    $batch[] = [
        'npsn' => $npsn,
        'nama' => $nama,
        'nuptk' => mt_rand(1, 100) <= 55 ? (string) mt_rand(1000000000000000, 9999999999999999) : null,
        'jk' => $jk,
        'tempat_lahir' => $tempat[array_rand($tempat)],
        'tanggal_lahir' => sprintf('%04d-%02d-%02d', $thn, $bln, $lahir),
        'nip' => $pegawai ? (string) mt_rand(100000000000000000, 999999999999999999) : null,
        'status_kepegawaian' => $st,
        'jenis_ptk' => $jenis,
        'gelar_depan' => null,
        'gelar_belakang' => $isGuru ? 'S.Pd' : null,
        'jenjang' => $jenjangPool[array_rand($jenjangPool)],
        'jurusan' => $jurusan[array_rand($jurusan)],
        'sertifikasi' => mt_rand(1, 100) <= 35 ? 'Sudah' : null,
        'tmt_kerja' => sprintf('%04d-%02d-01', mt_rand(2005, 2025), mt_rand(1, 12)),
        'tugas_tambahan' => mt_rand(1, 100) <= 20 ? ['Wali Kelas', 'Pembina OSIS', 'Kepala Bengkel', 'Pembina Ekstrakurikuler'][mt_rand(0, 3)] : null,
        'mengajar' => $isGuru ? $mapel[array_rand($mapel)] : null,
        'jam_tugas_tambahan' => 0,
        'jjm' => $isGuru ? mt_rand(12, 30) : 0,
        'total_jjm' => $isGuru ? mt_rand(12, 42) : 0,
        'siswa' => $isGuru ? mt_rand(0, 160) : 0,
        'kompetensi' => $isGuru ? 'Mengajar' : 'Tenaga Kependidikan',
        'nik' => $acakNik(),
        'jabatan_ptk' => $isGuru ? 'Guru' : ['Staf TU', 'Laboran', 'Pustakawan', 'Keamanan'][mt_rand(0, 3)],
        'raw_json' => '{"dummy":true}',
        'tahun_ajaran' => $tahun,
        'is_dummy' => 1,
        'created_at' => $now,
        'updated_at' => $now,
    ];

    if (count($batch) >= 1000) {
        DB::table('dapodik_ptk')->insert($batch);
        $inserted += count($batch);
        $batch = [];
        if ($inserted % 20000 === 0) {
            echo "  {$inserted}/{$sisa}...\n";
        }
    }
}
if ($batch !== []) {
    DB::table('dapodik_ptk')->insert($batch);
    $inserted += count($batch);
}
DB::commit();

$detik = round(microtime(true) - $start, 1);
echo "Selesai: {$inserted} baris dummy disisipkan dalam {$detik}s.\n";
echo "Total dummy sekarang: " . DB::table('dapodik_ptk')->where('is_dummy', 1)->count() . "\n";
