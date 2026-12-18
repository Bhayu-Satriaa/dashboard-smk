<?php
/**
 * Seed data dummy untuk SEMUA sekolah kecuali SMK Negeri 7 Samarinda (30403017).
 * Semua tabel terkait diisi (kecuali dapodik_ptk yang sudah punya seed sendiri).
 * Semua baris ditandai is_dummy = 1 (aman dihapus lewat --hapus).
 *
 *   php tests/seed_dummy_sekolah.php            -> semua sekolah (107 sekolah)
 *   php tests/seed_dummy_sekolah.php --hapus    -> hapus SEMUA data dummy (termasuk PTK 100rb)
 *   php tests/seed_dummy_sekolah.php 3          -> uji coba 3 sekolah saja
 */
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = [
    'guru_magang_industri', 'guru_tamu', 'peserta_didik_aktif', 'peserta_didik_pkl',
    'peserta_didik_mengulang', 'peserta_didik_berhenti', 'peserta_didik_mutasi',
    'prestasi_siswa', 'data_industri', 'mou_kerjasama', 'mou_dokumen',
    'unit_produksi_tefa', 'dapodik_rombel', 'kompetensi_keahlian',
    'alumni_bekerja', 'penelusuran_lulusan',
];

$args = array_slice($argv, 1);

if (in_array('--hapus', $args, true)) {
    $total = 0;
    foreach (array_merge($tables, ['dapodik_ptk']) as $t) {
        if (Schema::hasTable($t) && Schema::hasColumn($t, 'is_dummy')) {
            $n = DB::table($t)->where('is_dummy', 1)->delete();
            $total += $n;
            echo str_pad($t, 24) . " dihapus: {$n}\n";
        }
    }
    echo "TOTAL dihapus: {$total}\n";
    exit(0);
}

foreach ($tables as $t) {
    if (!Schema::hasColumn($t, 'is_dummy')) {
        fwrite(STDERR, "Kolom is_dummy belum ada di tabel {$t}. Jalankan: php artisan migrate --force\n");
        exit(1);
    }
}

$limit = null;
foreach ($args as $a) {
    if (ctype_digit((string) $a)) {
        $limit = (int) $a;
    }
}

$npsnList = DB::table('tabel_sekolah')->where('NPSN', '!=', '30403017')->orderBy('NPSN')->pluck('NPSN')->all();
if ($limit) {
    $npsnList = array_slice($npsnList, 0, $limit);
}
if ($npsnList === []) {
    fwrite(STDERR, "Tidak ada sekolah target.\n");
    exit(1);
}

$sekolah = DB::table('tabel_sekolah')->get()->keyBy('NPSN');

// Bersihkan dummy lama di tabel-tabel ini saja (dapodik_ptk dummy dibiarkan)
foreach ($tables as $t) {
    DB::table($t)->where('is_dummy', 1)->delete();
}

$now = date('Y-m-d H:i:s');
$tahun = '2026/2027';
mt_srand(18062026);

// ---------- kamus ----------
$depan = ['Ahmad', 'Muhammad', 'Andi', 'Abdul', 'Rizky', 'Dimas', 'Bagas', 'Fajar', 'Hendra', 'Bayu', 'Rudi', 'Agus', 'Bambang', 'Slamet', 'Joko', 'Eko', 'Wahyu', 'Arif', 'Nur', 'Siti', 'Dewi', 'Rina', 'Fitri', 'Indah', 'Putri', 'Lestari', 'Ayu', 'Sri', 'Ratna', 'Yuni', 'Dian', 'Wulan', 'Intan', 'Maya', 'Nadia', 'Salma', 'Aisyah', 'Hana', 'Rahma', 'Zahra', 'Iqbal', 'Farhan', 'Hafiz', 'Naufal', 'Rafi', 'Yusuf', 'Ilham', 'Arman', 'Taufik', 'Hidayat'];
$tengah = ['Pratama', 'Saputra', 'Nugraha', 'Wijaya', 'Kurniawan', 'Setiawan', 'Hidayat', 'Ramadhan', 'Maulana', 'Firdaus', 'Purnama', 'Wibowo', 'Susanto', 'Hakim', 'Gunawan', 'Haryanto', 'Rahman', 'Syahputra', 'Lestari', 'Anggraeni', 'Puspita', 'Permata', 'Sari', 'Dewi', 'Aulia', 'Maharani', 'Kusuma', 'Utami', 'Wulandari', 'Novitasari', 'Handayani', 'Fitriani'];
$belakang = ['Alfiansyah', 'Alamsyah', 'Hidayatullah', 'Prasetyo', 'Wicaksono', 'Syahputra', 'Ramadani', 'Fauzi', 'Kurniasih', 'Suryadi', 'Hakim', 'Maulana', 'Wijayanti', 'Nugroho', 'Purnomo', 'Santoso', 'Wibisono', 'Halim', 'Siregar', 'Lubis', 'Simanjuntak', 'Sinaga', 'Ginting', 'Rahmat', 'Zulkarnain'];
$tempat = ['Samarinda', 'Balikpapan', 'Bontang', 'Tenggarong', 'Sangatta', 'Sendawar', 'Tanah Grogot', 'Penajam', 'Ujoh Bilang', 'Tanjung Redeb', 'Tarakan', 'Banjarmasin', 'Makassar', 'Surabaya'];
$kotaKaltim = ['Samarinda', 'Balikpapan', 'Bontang', 'Kutai Kartanegara', 'Kutai Timur', 'Kutai Barat', 'Berau', 'Paser', 'Penajam Paser Utara', 'Mahakam Ulu'];
$agamaList = ['Islam' => 82, 'Kristen' => 9, 'Katholik' => 5, 'Hindu' => 1, 'Budha' => 2];
$agamaPool = [];
foreach ($agamaList as $a => $b) {
    $agamaPool = array_merge($agamaPool, array_fill(0, $b, $a));
}

$jurusanList = [
    'Teknik Komputer dan Jaringan', 'Rekayasa Perangkat Lunak', 'Desain Komunikasi Visual', 'Animasi',
    'Akuntansi dan Keuangan Lembaga', 'Bisnis dan Pemasaran', 'Otomatisasi dan Tata Kelola Perkantoran',
    'Teknik Otomotif', 'Teknik Mesin', 'Teknik Elektronika', 'Teknik Pengelasan',
    'Teknik Konstruksi dan Perumahan', 'Tata Boga', 'Perhotelan', 'Agribisnis Tanaman Pangan',
    'Agribisnis Ternak', 'Teknik Geomatika', 'Kimia Analisis', 'Farmasi Klinis dan Komunitas', 'Tata Kecantikan Kulit dan Rambut',
];
$bidangUsahaList = ['Teknologi Informasi', 'Perdagangan', 'Konstruksi', 'Manufaktur', 'Perhotelan', 'Restoran & Katering', 'Otomotif', 'Logistik', 'Kesehatan', 'Keuangan', 'Pertanian', 'Perkebunan', 'Pertambangan', 'Perikanan', 'Pariwisata', 'Pendidikan', 'Media & Hiburan', 'Telekomunikasi', 'Energi', 'Retail'];
$ptPrefix = ['PT', 'CV', 'PT', 'UD', 'PT'];
$ptKata1 = ['Maju', 'Berkah', 'Sinar', 'Karya', 'Mitra', 'Bintang', 'Alam', 'Bumi', 'Sumber', 'Cahaya', 'Prima', 'Mekar', 'Indah', 'Tunas', 'Surya', 'Khatulistiwa', 'Sentosa', 'Nusantara', 'Lestari', 'Mandiri'];
$ptKata2 = ['Teknologi', 'Media', 'Kreatif', 'Digital', 'Logistik', 'Konstruksi', 'Sejahtera', 'Makmur', 'Abadi', 'Jaya', 'Kencana', 'Persada', 'Gemilang', 'Utama', 'Solusi', 'Mandiri', 'Bersama', 'Pratama'];
$ptAkhir = ['', '', '', 'Indonesia', 'Kaltim', 'Samarinda', 'Group', 'Corp'];
$penghasilan = ['Kurang dari Rp. 500,000', 'Rp. 500,000 - Rp. 999,999', 'Rp. 1,000,000 - Rp. 1,999,999', 'Rp. 2,000,000 - Rp. 4,999,999', 'Rp. 5,000,000 - Rp. 20,000,000', 'Tidak Berpenghasilan'];
$pekerjaanOrtu = ['Petani', 'Nelayan', 'Buruh', 'Wiraswasta', 'Karyawan Swasta', 'PNS', 'Pedagang', 'Karyawan BUMN', 'Ibu Rumah Tangga', 'Tidak Bekerja', 'Sopir', 'Guru'];
$jenjangOrtu = ['SD', 'SMP', 'SMA', 'SMK', 'D3', 'S1', 'S2'];
$pendidikanGuru = ['S1', 'S1', 'S1', 'S2', 'D4', 'D3'];

$daftarLombaAkademik = [
    ['LKS Teknologi Informasi Piranti Lunak untuk Bisnis (IT Software Solution for Business)', 'LKS'],
    ['LKS Teknologi Informasi Sistem Administrasi Jaringan (IT Network System Administration)', 'LKS'],
    ['LKS Teknologi Keamanan Siber (Cyber Security)', 'LKS'],
    ['LKS Komputasi Awan (Cloud Computing)', 'LKS'],
    ['LKS Teknologi Desain Grafis (Graphic Design Technology)', 'LKS'],
    ['LKS Teknik Desain Laman (Web Technologies)', 'LKS'],
    ['LKS Kabel Jaringan Komputer Informasi (Information Network Cabling)', 'LKS'],
    ['Olimpiade Sains Nasional (OSN) Matematika', 'OSN'],
    ['Olimpiade Sains Nasional (OSN) Informatika', 'OSN'],
    ['Cerdas Cermat Ekonomi', 'Lomba'],
    ['Debat Bahasa Inggris Tingkat Provinsi', 'Debat'],
    ['Kompetisi Karya Tulis Ilmiah Remaja', 'KTI'],
    ['Olimpiade Akuntansi', 'Lomba'],
];
$daftarLombaNon = [
    ['FLS2N cabang Film Pendek', 'FLS2N'],
    ['FLS2N cabang Monolog', 'FLS2N'],
    ['FLS2N cabang Kriya', 'FLS2N'],
    ['FLS2N cabang Gitar Solo', 'FLS2N'],
    ['FLS2N cabang Bulu Tangkis', 'FLS2N'],
    ['FLS3N Menyanyi Solo', 'FLS3N'],
    ['FLS3N Desain Poster', 'FLS3N'],
    ['FLS3N Jurnalistik', 'FLS3N'],
    ['POPDA Bola Voli', 'POPDA'],
    ['POPDA Futsal', 'POPDA'],
    ['POPDA Atletik 4 x 100 m', 'POPDA'],
    ['POPNAS Taekwondo', 'POPNAS'],
    ['POPNAS Pencak Silat', 'POPNAS'],
    ['Kejurprov Bridge', 'Kejurprov'],
    ['Turnamen E-Sport Mobile Legends', 'E-Sport'],
    ['Pekan Olahraga Pelajar Basket', 'POPDA'],
    ['Lomba Tari Kreasi', 'Seni'],
    ['Kreativitas Musik Tradisi', 'Seni'],
];
$daftarJuara = ['Juara 1' => 35, 'Juara 2' => 22, 'Juara 3' => 20, 'Juara 4' => 4, 'Harapan 1' => 6, 'Harapan 2' => 5, 'Harapan 3' => 4, 'Finalis' => 4];
$juaraPool = [];
foreach ($daftarJuara as $j => $b) {
    $juaraPool = array_merge($juaraPool, array_fill(0, $b, $j));
}
$tingkatPool = array_merge(
    array_fill(0, 45, 'Kota'),
    array_fill(0, 35, 'Provinsi'),
    array_fill(0, 18, 'Nasional'),
    array_fill(0, 2, 'Internasional')
);
$statusAlumni = [
    'Bekerja' => 36, 'Melanjutkan Studi' => 32, 'Wirausaha' => 12,
    'Melanjutkan Studi sambil Bekerja' => 9, 'Melanjutkan Studi sambil Wirausaha' => 4, 'Pengangguran' => 5,
];
$statusAlumniPool = [];
foreach ($statusAlumni as $s => $b) {
    $statusAlumniPool = array_merge($statusAlumniPool, array_fill(0, $b, $s));
}

$seqNisn = 1;
$seqNipd = 1;
$seqPt = 1;

$namaOrang = function () use ($depan, $tengah, $belakang): string {
    return $depan[array_rand($depan)] . ' ' . $tengah[array_rand($tengah)] . ' ' . $belakang[array_rand($belakang)];
};
$namaPerusahaan = function () use (&$seqPt, $ptPrefix, $ptKata1, $ptKata2, $ptAkhir): string {
    $seqPt++;
    $suf = $ptAkhir[array_rand($ptAkhir)];
    return $ptPrefix[array_rand($ptPrefix)] . ' ' . $ptKata1[array_rand($ptKata1)] . ' ' . $ptKata2[array_rand($ptKata2)] . ($suf ? ' ' . $suf : '') . ' ' . str_pad((string) $seqPt, 3, '0', STR_PAD_LEFT);
};
$peluang = fn (int $persen): bool => mt_rand(1, 100) <= $persen;
$tanggalAcak = fn (string $mulai, string $selesai): string => date('Y-m-d', mt_rand(strtotime($mulai), strtotime($selesai)));
$telp = function (): string {
    return '08' . mt_rand(1, 9) . (string) mt_rand(10000000, 99999999);
};
$nikAcak = fn (): string => '6472' . str_pad((string) mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);

$filter = function (string $table, array $row): array {
    static $cols = [];
    if (!isset($cols[$table])) {
        $cols[$table] = array_flip(Schema::getColumnListing($table));
    }
    return array_intersect_key($row, $cols[$table]);
};

$insert = function (string $table, array &$rows) use ($filter) {
    if ($rows === []) {
        return;
    }
    foreach (array_chunk($rows, 300) as $chunk) {
        DB::table($table)->insert(array_map(fn ($r) => $filter($table, $r), $chunk));
    }
    $rows = [];
};

$ringkas = array_fill_keys($tables, 0);

$startAll = microtime(true);
foreach ($npsnList as $idx => $npsn) {
    $kotaSekolah = $sekolah[$npsn]->KAB_KOTA ?: 'Samarinda';

    // ===== kompetensi keahlian (1-3 jurusan per sekolah) =====
    $jmlJurusan = mt_rand(1, 3);
    $kunci = array_rand($jurusanList, min($jmlJurusan, count($jurusanList)));
    $kunci = is_array($kunci) ? $kunci : [$kunci];
    $konsentrasi = [];
    $rows = [];
    foreach ($kunci as $k) {
        $jur = $jurusanList[$k];
        $konsentrasi[] = $jur;
        $rows[] = [
            'npsn' => $npsn,
            'bidang_keahlian' => in_array($jur, ['Akuntansi dan Keuangan Lembaga', 'Bisnis dan Pemasaran', 'Otomatisasi dan Tata Kelola Perkantoran']) ? 'Bisnis dan Manajemen' : (str_contains($jur, 'Teknik') ? 'Teknologi dan Rekayasa' : 'Pariwisata / Agribisnis'),
            'program_keahlian' => $jur,
            'kompetensi_keahlian' => $jur,
            'sk_izin' => $peluang(60) ? '421/' . mt_rand(10, 999) . '/DISDIK/' . mt_rand(2018, 2024) : null,
            'tanggal_izin' => $peluang(60) ? $tanggalAcak('2018-01-01', '2024-12-31') : null,
            'jumlah_pendaftar' => $peluang(70) ? mt_rand(24, 120) : null,
            'raw_json' => '{"dummy":true}',
            'tahun_ajaran' => $tahun,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['kompetensi_keahlian'] += count($rows);
    $insert('kompetensi_keahlian', $rows);

    // ===== data industri (8-16 per sekolah) =====
    $jmlIndustri = mt_rand(8, 16);
    $rows = [];
    for ($i = 0; $i < $jmlIndustri; $i++) {
        $bidang = $bidangUsahaList[array_rand($bidangUsahaList)];
        $kotaInd = $peluang(65) ? $kotaSekolah : $kotaKaltim[array_rand($kotaKaltim)];
        $rows[] = [
            'npsn' => $npsn,
            'nama_industri' => $namaPerusahaan(),
            'bidang_usaha' => $bidang,
            'alamat_industri' => 'Jl. ' . $tengah[array_rand($tengah)] . ' No. ' . mt_rand(1, 150),
            'kab_kota' => $kotaInd,
            'provinsi' => 'Kalimantan Timur',
            'kecamatan' => $peluang(60) ? $kotaInd : null,
            'kelurahan' => $peluang(55) ? 'Kel. ' . $tengah[array_rand($tengah)] : null,
            'kode_pos' => $peluang(40) ? (string) mt_rand(75000, 75799) : null,
            'email_industri' => $peluang(70) ? 'info' . mt_rand(1, 999) . '@' . strtolower(preg_replace('/[^a-z]/i', '', $ptKata2[array_rand($ptKata2)])) . '.co.id' : null,
            'no_telepon_industri' => $peluang(75) ? '0541' . mt_rand(100000, 999999) : null,
            'website' => $peluang(35) ? 'https://www.' . strtolower(preg_replace('/[^a-z]/i', '', $ptKata1[array_rand($ptKata1)])) . mt_rand(1, 99) . '.co.id' : null,
            'npwp' => $peluang(30) ? (string) mt_rand(100000000000000, 999999999999999) : null,
            'lintang' => $peluang(45) ? number_format(mt_rand(-50, 150) / 100, 6, '.', '') : null,
            'bujur' => $peluang(45) ? number_format(117 + mt_rand(0, 100) / 100, 6, '.', '') : null,
            'rt' => $peluang(30) ? (string) mt_rand(1, 20) : null,
            'rw' => $peluang(30) ? (string) mt_rand(1, 12) : null,
            'raw_json' => '{"dummy":true}',
            'tahun_ajaran' => $tahun,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['data_industri'] += count($rows);
    $insert('data_industri', $rows);

    $industri = DB::table('data_industri')->where('npsn', $npsn)->where('is_dummy', 1)
        ->get(['id', 'nama_industri', 'kab_kota', 'bidang_usaha'])->all();

    // ===== mou kerjasama (6-14 per sekolah, sebagian tanpa nomor) =====
    $rows = [];
    $jmlMou = mt_rand(6, 14);
    for ($i = 0; $i < $jmlMou && $industri !== []; $i++) {
        $ind = $industri[array_rand($industri)];
        $acakNomor = mt_rand(1, 100);
        $nomor = $acakNomor <= 35
            ? '800/' . mt_rand(100, 999) . '/SMKN/' . mt_rand(1, 30) . '/' . mt_rand(1, 12) . '/' . mt_rand(2021, 2025)
            : ($acakNomor <= 50 ? '-' : null);
        $rows[] = [
            'npsn' => $npsn,
            'nama_dudi' => $ind->nama_industri,
            'jenis_kerjasama' => ['Magang Praktek Kerja Industri (Prakerin) Siswa SMK', 'Praktek Kerja Lapangan', 'Rekrutmen Tenaga Kerja', 'Pelatihan Guru', 'Kelas Industri', 'Kunjungan Industri', 'Beasiswa'][array_rand([0, 1, 2, 3, 4, 5, 6])],
            'nomor_mou' => $nomor,
            'judul_mou' => $peluang(40) ? 'Kerjasama ' . $ind->bidang_usaha : null,
            'tgl_mulai' => $peluang(85) ? $tanggalAcak('2021-01-01', '2025-12-31') : null,
            'tgl_selesai' => $peluang(70) ? $tanggalAcak('2024-01-01', '2028-12-31') : null,
            'bidang_usaha' => $ind->bidang_usaha,
            'telp_kantor' => $peluang(50) ? '0541' . mt_rand(100000, 999999) : null,
            'contact_person' => $peluang(50) ? $namaOrang() : null,
            'telp_contact' => $peluang(40) ? $telp() : null,
            'jabatan_contact' => $peluang(35) ? ['HRD', 'Manager', 'Supervisor', 'Direktur', 'Admin'][mt_rand(0, 4)] : null,
            'raw_json' => '{"dummy":true}',
            'tahun_ajaran' => $tahun,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['mou_kerjasama'] += count($rows);
    $insert('mou_kerjasama', $rows);

    // ===== peserta didik aktif (70-200 per sekolah) =====
    $jmlSiswa = mt_rand(70, 200);
    $rows = [];
    $kelasPool = ['X' => 0, 'XI' => 0, 'XII' => 0];
    for ($i = 0; $i < $jmlSiswa; $i++) {
        $kelas = ['X', 'XI', 'XII'][$i % 3];
        $kons = $konsentrasi[array_rand($konsentrasi)];
        $rombel = $kelas . ' ' . $kons . ' ' . (mt_rand(1, 2));
        $jk = $peluang(54) ? 'L' : 'P';
        $depanNama = $jk === 'L' ? $depan[array_rand(array_slice($depan, 0, 19))] : null;
        $nama = $namaOrang();
        if ($jk === 'P') {
            $nama = ['Siti', 'Dewi', 'Rina', 'Fitri', 'Indah', 'Putri', 'Ayu', 'Sri', 'Ratna', 'Yuni', 'Dian', 'Wulan', 'Intan', 'Maya', 'Nadia', 'Salma', 'Aisyah', 'Hana', 'Rahma', 'Zahra'][mt_rand(0, 19)] . ' ' . $tengah[array_rand($tengah)] . ' ' . $belakang[array_rand($belakang)];
        }
        $thnLahir = 2026 - (15 + mt_rand(0, 3));
        $nisn = '00' . str_pad((string) $seqNisn++, 8, '0', STR_PAD_LEFT);
        $nipd = (string) (2026) . str_pad((string) $seqNipd++, 5, '0', STR_PAD_LEFT);
        $ayahNama = $peluang(85) ? $namaOrang() : null;
        $ibuNama = $peluang(85) ? $namaOrang() : null;
        $rows[] = [
            'npsn' => $npsn,
            'nisn' => $nisn,
            'nipd' => $nipd,
            'nama' => $nama,
            'jk' => $jk,
            'kelas' => $kelas,
            'konsentrasi_keahlian' => $kons,
            'rombel' => $rombel,
            'tempat_lahir' => $tempat[array_rand($tempat)],
            'tanggal_lahir' => sprintf('%04d-%02d-%02d', $thnLahir, mt_rand(1, 12), mt_rand(1, 28)),
            'nik' => $peluang(88) ? $nikAcak() : null,
            'agama' => $peluang(95) ? $agamaPool[array_rand($agamaPool)] : null,
            'alamat' => $peluang(90) ? 'Jl. ' . $tengah[array_rand($tengah)] . ' No. ' . mt_rand(1, 200) : null,
            'rt' => $peluang(60) ? (string) mt_rand(1, 15) : null,
            'rw' => $peluang(60) ? (string) mt_rand(1, 10) : null,
            'kelurahan' => $peluang(55) ? 'Kel. ' . $tengah[array_rand($tengah)] : null,
            'kecamatan' => $peluang(55) ? $kotaSekolah : null,
            'kode_pos' => $peluang(40) ? (string) mt_rand(75000, 75799) : null,
            'jenis_tinggal' => $peluang(30) ? ['Bersama orang tua', 'Kost', 'Pesantren', 'Saudara'][mt_rand(0, 3)] : null,
            'alat_transportasi' => $peluang(30) ? ['Sepeda motor', 'Jalan kaki', 'Sepeda', 'Antar orang tua'][mt_rand(0, 3)] : null,
            'telepon' => $peluang(25) ? '0541' . mt_rand(100000, 999999) : null,
            'hp' => $peluang(68) ? $telp() : null,
            'email' => $peluang(22) ? strtolower(preg_replace('/\s+/', '.', $nama)) . mt_rand(1, 99) . '@gmail.com' : null,
            'skhun' => $peluang(45) ? 'DN-' . mt_rand(1000000, 9999999) : null,
            'penerima_kps' => $peluang(8) ? 'Ya' : 'Tidak',
            'no_kps' => null,
            'penerima_kip' => $peluang(7) ? 'Ya' : 'Tidak',
            'nomor_kip' => null,
            'nama_di_kip' => null,
            'ayah_nama' => $ayahNama,
            'ayah_tahun_lahir' => $peluang(45) ? (string) mt_rand(1968, 1986) : null,
            'ayah_jenjang_pendidikan' => $peluang(45) ? $jenjangOrtu[array_rand($jenjangOrtu)] : null,
            'ayah_pekerjaan' => $peluang(70) ? $pekerjaanOrtu[array_rand($pekerjaanOrtu)] : null,
            'ayah_penghasilan' => $peluang(65) ? $penghasilan[array_rand($penghasilan)] : null,
            'ayah_nik' => $peluang(35) ? $nikAcak() : null,
            'ibu_nama' => $ibuNama,
            'ibu_tahun_lahir' => $peluang(40) ? (string) mt_rand(1970, 1989) : null,
            'ibu_jenjang_pendidikan' => $peluang(40) ? $jenjangOrtu[array_rand($jenjangOrtu)] : null,
            'ibu_pekerjaan' => $peluang(60) ? $pekerjaanOrtu[array_rand($pekerjaanOrtu)] : null,
            'ibu_penghasilan' => $peluang(50) ? $penghasilan[array_rand($penghasilan)] : null,
            'ibu_nik' => $peluang(30) ? $nikAcak() : null,
            'wali_nama' => $peluang(12) ? $namaOrang() : null,
            'konfirmasi_nama' => null,
            'no_kk' => $peluang(65) ? (string) mt_rand(1000000000000000, 9999999999999999) : null,
            'no_reg_akta_lahir' => $peluang(30) ? 'AL-' . mt_rand(100000, 999999) : null,
            'bank' => $peluang(12) ? ['BRI', 'BNI', 'Mandiri', 'BSI'][mt_rand(0, 3)] : null,
            'no_rekening' => $peluang(10) ? (string) mt_rand(1000000000, 9999999999) : null,
            'layak_pip' => $peluang(5) ? 'Ya' : 'Tidak',
            'kebutuhan_khusus' => $peluang(3) ? 'Ya' : 'Tidak',
            'sekolah_asal' => $peluang(50) ? 'SMP Negeri ' . mt_rand(1, 20) . ' ' . $tempat[array_rand($tempat)] : null,
            'anak_ke' => $peluang(45) ? (string) mt_rand(1, 5) : null,
            'jml_saudara' => $peluang(35) ? (string) mt_rand(0, 6) : null,
            'jk' => $jk,
            'tahun_ajaran' => $tahun,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['peserta_didik_aktif'] += count($rows);
    $insert('peserta_didik_aktif', $rows);

    // pool siswa untuk relasi tabel lain
    $pool = DB::table('peserta_didik_aktif')->where('npsn', $npsn)->where('is_dummy', 1)
        ->get(['id', 'nisn', 'nama', 'kelas', 'rombel', 'konsentrasi_keahlian', 'jk'])->all();

    // ===== dapodik rombel (dari rombel yang terbentuk) =====
    $perRombel = [];
    foreach ($pool as $s) {
        $key = $s->rombel ?: ($s->kelas . ' ' . $s->konsentrasi_keahlian);
        if (!isset($perRombel[$key])) {
            $perRombel[$key] = ['kelas' => $s->kelas, 'l' => 0, 'p' => 0];
        }
        $perRombel[$key][$s->jk === 'L' ? 'l' : 'p']++;
    }
    $rows = [];
    $noR = 1;
    foreach ($perRombel as $namaR => $inf) {
        $rows[] = [
            'npsn' => $npsn,
            'nama_rombel' => $namaR,
            'tingkat_kelas' => $inf['kelas'],
            'siswa_l' => $inf['l'],
            'siswa_p' => $inf['p'],
            'siswa_total' => $inf['l'] + $inf['p'],
            'wali_kelas' => $peluang(80) ? $namaOrang() : null,
            'kurikulum' => 'Kurikulum Merdeka',
            'ruangan' => $peluang(50) ? 'Ruang ' . str_pad((string) $noR++, 2, '0', STR_PAD_LEFT) : null,
            'raw_json' => '{"dummy":true}',
            'tahun_ajaran' => $tahun,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['dapodik_rombel'] += count($rows);
    $insert('dapodik_rombel', $rows);

    // ===== peserta didik pkl =====
    $jmlPkl = min(count($pool), (int) round(count($pool) * mt_rand(25, 50) / 100));
    $rows = [];
    $pilih = (array) array_rand($pool, max(1, $jmlPkl));
    $mouNomor = DB::table('mou_kerjasama')->where('npsn', $npsn)->where('is_dummy', 1)
        ->whereNotNull('nomor_mou')->where('nomor_mou', '!=', '-')->pluck('nomor_mou', 'nama_dudi');
    foreach ((array) $pilih as $pi) {
        $s = $pool[$pi];
        $ind = $industri[array_rand($industri)];
        $acak = mt_rand(1, 100);
        if ($acak <= 55) {
            $status = 'Selesai';
            $mulai = $tanggalAcak('2025-07-01', '2025-10-01');
            $selesai = date('Y-m-d', strtotime($mulai . ' + ' . mt_rand(3, 6) . ' months'));
        } elseif ($acak <= 85) {
            $status = 'Sedang Berjalan';
            $mulai = $tanggalAcak('2026-06-15', '2026-08-01');
            $selesai = date('Y-m-d', strtotime($mulai . ' + 6 months'));
        } else {
            $status = 'Belum Mulai';
            $mulai = $tanggalAcak('2027-01-05', '2027-03-01');
            $selesai = date('Y-m-d', strtotime($mulai . ' + 3 months'));
        }
        $rows[] = [
            'npsn' => $npsn,
            'nama_peserta' => $s->nama,
            'kelas' => $s->kelas,
            'konsentrasi_keahlian' => $s->konsentrasi_keahlian,
            'rombel' => $s->rombel,
            'nama_industri' => $ind->nama_industri,
            'data_industri_id' => $ind->id,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $peluang(80) ? $selesai : null,
            'tahun_pelajaran' => 2026,
            'status' => $status,
            'nama_pembimbing_1' => $namaOrang(),
            'nama_pembimbing_2' => $peluang(45) ? $namaOrang() : null,
            'no_mou' => $peluang(40) && isset($mouNomor[$ind->nama_industri]) ? $mouNomor[$ind->nama_industri] : null,
            'jenis_aktivitas' => $peluang(70) ? 'Praktek Kerja Lapangan' : null,
            'judul_aktivitas' => $peluang(30) ? 'PKL di ' . $ind->bidang_usaha : null,
            'sk_tugas' => $peluang(25) ? 'SK/' . mt_rand(100, 999) . '/SMK/' . mt_rand(2024, 2026) : null,
            'tingkat_pendidikan' => 'SMK',
            'nisn' => $s->nisn,
            'peserta_didik_id' => $s->id,
            'raw_json' => '{"dummy":true}',
            'tahun_ajaran' => $tahun,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['peserta_didik_pkl'] += count($rows);
    $insert('peserta_didik_pkl', $rows);

    // ===== mengulang / berhenti / mutasi =====
    $rows = [];
    $jmlMengulang = mt_rand(1, 6);
    for ($i = 0; $i < $jmlMengulang && $pool !== []; $i++) {
        $s = $pool[array_rand($pool)];
        $rows[] = [
            'npsn' => $npsn,
            'nama_peserta' => $s->nama,
            'kelas' => $s->kelas,
            'konsentrasi_keahlian' => $s->konsentrasi_keahlian,
            'alasan' => ['Nilai di bawah KKM', 'Tidak naik kelas', 'Kehadiran kurang', 'Permintaan orang tua', 'Mengulang mata pelajaran produktif'][mt_rand(0, 4)],
            'tahun_ajaran' => $tahun,
            'status' => 'Mengulang',
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['peserta_didik_mengulang'] += count($rows);
    $insert('peserta_didik_mengulang', $rows);

    $rows = [];
    $jmlBerhenti = mt_rand(1, 8);
    for ($i = 0; $i < $jmlBerhenti && $pool !== []; $i++) {
        $s = $pool[array_rand($pool)];
        $rows[] = [
            'npsn' => $npsn,
            'nama_peserta' => $s->nama,
            'kelas' => $s->kelas,
            'konsentrasi_keahlian' => $s->konsentrasi_keahlian,
            'alasan' => ['Pindah domisili', 'Bekerja', 'Sakit keras', 'Menikah', 'Alasan keluarga', 'Tidak diketahui', ''][mt_rand(0, 6)],
            'tahun_ajaran' => $tahun,
            'status' => $peluang(85) ? 'Berhenti' : 'Keluar',
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['peserta_didik_berhenti'] += count($rows);
    $insert('peserta_didik_berhenti', $rows);

    $rows = [];
    $jmlMutasi = mt_rand(1, 7);
    for ($i = 0; $i < $jmlMutasi && $pool !== []; $i++) {
        $s = $pool[array_rand($pool)];
        $rows[] = [
            'npsn' => $npsn,
            'nisn' => $s->nisn,
            'nama_peserta' => $s->nama,
            'kelas' => $s->kelas,
            'konsentrasi_keahlian' => $peluang(80) ? $s->konsentrasi_keahlian : null,
            'jenis_mutasi' => $peluang(55) ? 'Masuk' : 'Keluar',
            'tanggal_mutasi' => $peluang(75) ? $tanggalAcak('2025-07-01', '2026-12-01') : null,
            'alasan' => $peluang(80) ? ['Mengikuti orang tua', 'Pindah domisili', 'Permintaan sendiri', 'Dekat dengan rumah'][mt_rand(0, 3)] : null,
            'sekolah_asal_tujuan' => $peluang(75) ? 'SMK ' . ['Negeri', 'Swasta'][mt_rand(0, 1)] . ' ' . $kotaKaltim[array_rand($kotaKaltim)] : null,
            'tahun_ajaran' => $tahun,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['peserta_didik_mutasi'] += count($rows);
    $insert('peserta_didik_mutasi', $rows);

    // ===== prestasi siswa =====
    $rows = [];
    $jmlPrestasi = mt_rand(1, 12);
    for ($i = 0; $i < $jmlPrestasi && $pool !== []; $i++) {
        $s = $pool[array_rand($pool)];
        $akademik = $peluang(55);
        $lomba = $akademik ? $daftarLombaAkademik[array_rand($daftarLombaAkademik)] : $daftarLombaNon[array_rand($daftarLombaNon)];
        $thn = mt_rand(2022, 2026);
        $rows[] = [
            'npsn' => $npsn,
            'nama_siswa' => $s->nama,
            'nisn' => $peluang(30) ? $s->nisn : null,
            'nama_lomba' => $lomba[0] . ' ' . $thn,
            'kategori' => $akademik ? 'Akademik' : 'Non-akademik',
            'tingkat_lomba' => $tingkatPool[array_rand($tingkatPool)],
            'juara' => $juaraPool[array_rand($juaraPool)],
            'tahun' => $thn,
            'tanggal' => $peluang(35) ? sprintf('%04d-%02d-%02d', $thn, mt_rand(1, 12), mt_rand(1, 28)) : null,
            'penyelenggara' => $peluang(65) ? ['Dinas Pendidikan', 'MKKS', 'KONI Kaltim', 'Dispora', 'Kemendikdasmen', 'MGMP'][mt_rand(0, 5)] : null,
            'hadiah' => $peluang(30) ? (string) (mt_rand(1, 5) * 1000000) : null,
            'jenis_prestasi' => $peluang(40) ? ['Individu', 'Tim'][mt_rand(0, 1)] : null,
            'keterangan' => $peluang(15) ? 'Dummy uji' : null,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['prestasi_siswa'] += count($rows);
    $insert('prestasi_siswa', $rows);

    // ===== guru magang industri =====
    $rows = [];
    $jmlMagang = mt_rand(1, 5);
    for ($i = 0; $i < $jmlMagang; $i++) {
        $ind = $industri !== [] && $peluang(60) ? $industri[array_rand($industri)] : null;
        $mulai = $tanggalAcak('2025-06-01', '2026-08-01');
        $rows[] = [
            'npsn' => $npsn,
            'nama_guru' => $namaOrang(),
            'nama_perusahaan' => $ind ? $ind->nama_industri : $namaPerusahaan(),
            'alamat_perusahaan' => 'Jl. ' . $tengah[array_rand($tengah)] . ' No. ' . mt_rand(1, 120),
            'kab_kota_perusahaan' => $ind ? $ind->kab_kota : $kotaKaltim[array_rand($kotaKaltim)],
            'provinsi_perusahaan' => 'Kalimantan Timur',
            'durasi_magang' => ['1 bulan', '2 bulan', '3 bulan', '6 bulan'][mt_rand(0, 3)],
            'email_perusahaan' => $peluang(60) ? 'hrd' . mt_rand(1, 99) . '@perusahaan.co.id' : null,
            'no_telepon_perusahaan' => $peluang(60) ? '0541' . mt_rand(100000, 999999) : null,
            'tanggal_mulai' => $peluang(70) ? $mulai : null,
            'tanggal_selesai' => $peluang(60) ? date('Y-m-d', strtotime($mulai . ' + ' . mt_rand(1, 3) . ' months')) : null,
            'surat_tugas' => $peluang(50) ? 'ST/' . mt_rand(1, 300) . '/2026' : null,
            'sertifikat' => $peluang(40) ? 'sertifikat-magang-' . $npsn . '-' . $i . '.pdf' : null,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['guru_magang_industri'] += count($rows);
    $insert('guru_magang_industri', $rows);

    // ===== guru tamu =====
    $rows = [];
    $jmlTamu = mt_rand(1, 4);
    for ($i = 0; $i < $jmlTamu; $i++) {
        $rows[] = [
            'npsn' => $npsn,
            'nama_guru_tamu' => $namaOrang(),
            'kebutuhan_guru_tamu' => ['Penguatan Mapel Produktif', 'Pembelajaran Kewirausahaan', 'Sosialisasi Dunia Kerja', 'Pembinaan PKL', 'Teknologi Baru'][mt_rand(0, 4)],
            'jumlah_guru_tamu' => mt_rand(1, 3),
            'jumlah_capaian_pembelajaran' => $peluang(60) ? mt_rand(2, 8) : 0,
            'jumlah_jam_pelajaran' => $peluang(85) ? mt_rand(2, 10) : 0,
            'tahun' => 2026,
            'materi_pembahasan' => $peluang(60) ? 'Materi ' . $bidangUsahaList[array_rand($bidangUsahaList)] : null,
            'dokumentasi' => $peluang(30) ? 'dokumentasi-' . $npsn . '-' . $i . '.jpg' : null,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['guru_tamu'] += count($rows);
    $insert('guru_tamu', $rows);

    // ===== unit produksi / TEFA =====
    $rows = [];
    $jmlUnit = mt_rand(1, 2);
    for ($i = 0; $i < $jmlUnit; $i++) {
        $kons = $konsentrasi[array_rand($konsentrasi)];
        $rows[] = [
            'npsn' => $npsn,
            'nama_unit_produksi' => 'Unit ' . ['Produksi', 'Jasa', 'TEFA'][mt_rand(0, 2)] . ' ' . $kons,
            'kompetensi_keahlian' => $kons,
            'kelompok_produksi' => ['Barang', 'Jasa', 'Makanan & Minuman', 'Jasa Pendidikan'][mt_rand(0, 3)],
            'jenis' => $peluang(60) ? 'TEFA' : 'UP',
            'tahun' => (string) mt_rand(2022, 2025),
            'keterangan' => $peluang(50) ? 'Unit usaha sekolah (data dummy)' : null,
            'raw_json' => '{"dummy":true}',
            'tahun_ajaran' => $tahun,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['unit_produksi_tefa'] += count($rows);
    $insert('unit_produksi_tefa', $rows);

    // ===== alumni bekerja (3 angkatan) =====
    $rows = [];
    $perTahunAlumni = [];
    foreach ([2023, 2024, 2025] as $thLulus) {
        // semua sekolah punya data alumni (variasi ada di jumlah & field kosong)
        $nAlumni = mt_rand(15, 45);
        $perTahunAlumni[$thLulus] = $nAlumni;
        for ($i = 0; $i < $nAlumni; $i++) {
            $status = $statusAlumniPool[array_rand($statusAlumniPool)];
            $nama = $namaOrang();
            $kons = $konsentrasi[array_rand($konsentrasi)];
            $pt = ['Politeknik Negeri Samarinda', 'Universitas Mulawarman', 'Universitas Balikpapan', 'Universitas Mulia', 'Politeknik Negeri Balikpapan', 'Universitas Islam Negeri Samarinda'][mt_rand(0, 5)];
            $rows[] = [
                'npsn' => $npsn,
                'nama_alumni' => $nama,
                'tahun_lulus' => (string) $thLulus,
                'status' => $status,
                'nama_perusahaan' => in_array($status, ['Bekerja', 'Melanjutkan Studi sambil Bekerja'], true) && $peluang(90) ? $namaPerusahaan() : null,
                'posisi' => in_array($status, ['Bekerja', 'Melanjutkan Studi sambil Bekerja'], true) ? ['Staff Admin', 'Operator', 'Teknisi', 'Kasir', 'Sales', 'Desainer', 'Programmer', 'Barista'][mt_rand(0, 7)] : null,
                'masa_tunggu_bulan' => in_array($status, ['Bekerja', 'Wirausaha'], true) ? mt_rand(0, 8) : null,
                'sesuai_keahlian' => in_array($status, ['Bekerja'], true) ? ($peluang(65) ? 'Sesuai' : 'Tidak Sesuai') : null,
                'penghasilan_diatas_umr' => in_array($status, ['Bekerja'], true) ? ($peluang(50) ? 'Ya' : 'Tidak') : null,
                'nama_pt' => in_array($status, ['Melanjutkan Studi', 'Melanjutkan Studi sambil Bekerja', 'Melanjutkan Studi sambil Wirausaha'], true) ? $pt : null,
                'jurusan' => in_array($status, ['Melanjutkan Studi', 'Melanjutkan Studi sambil Bekerja', 'Melanjutkan Studi sambil Wirausaha'], true) ? $kons : null,
                'nisn' => $peluang(50) ? '00' . str_pad((string) mt_rand(1, 99999999), 8, '0', STR_PAD_LEFT) : null,
                'kompetensi_keahlian' => $peluang(70) ? $kons : null,
                'jenis_kelamin' => $peluang(70) ? ($peluang(55) ? 'L' : 'P') : null,
                'kota_kerja' => in_array($status, ['Melanjutkan Studi sambil Bekerja', 'Melanjutkan Studi sambil Wirausaha'], true) || $status === 'Bekerja' ? $kotaKaltim[array_rand($kotaKaltim)] : null,
                'provinsi_kerja' => in_array($status, ['Melanjutkan Studi sambil Bekerja', 'Melanjutkan Studi sambil Wirausaha'], true) || $status === 'Bekerja' ? 'Kalimantan Timur' : null,
                'kota_usaha' => in_array($status, ['Melanjutkan Studi sambil Wirausaha', 'Wirausaha'], true) ? $kotaKaltim[array_rand($kotaKaltim)] : null,
                'bidang_usaha' => in_array($status, ['Melanjutkan Studi sambil Wirausaha', 'Wirausaha'], true) ? $bidangUsahaList[array_rand($bidangUsahaList)] : null,
                'jenis_usaha' => in_array($status, ['Melanjutkan Studi sambil Wirausaha', 'Wirausaha'], true) ? ['Produk', 'Jasa'][mt_rand(0, 1)] : null,
                'nama_produk_usaha' => in_array($status, ['Melanjutkan Studi sambil Wirausaha', 'Wirausaha'], true) && $peluang(50) ? 'Usaha ' . $bidangUsahaList[array_rand($bidangUsahaList)] : null,
                'keselarasan_studi' => $peluang(45) ? ($peluang(65) ? 'Selaras' : 'Tidak Selaras') : null,
                'is_dummy' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
    }
    $ringkas['alumni_bekerja'] += count($rows);
    $insert('alumni_bekerja', $rows);

    // ===== penelusuran lulusan (rekap) =====
    $rows = [];
    foreach ($perTahunAlumni as $thLulus => $nAlumni) {
        if ($thLulus !== 2025 && $peluang(15)) {
            continue; // tahun lama kadang tidak diisi, tahun terbaru selalu ada
        }
        $lulusan = $nAlumni + mt_rand(0, 15);
        $bekerja = (int) round($nAlumni * mt_rand(35, 55) / 100);
        $lanjut = (int) round($nAlumni * mt_rand(25, 45) / 100);
        $wira = (int) round($nAlumni * mt_rand(5, 15) / 100);
        $rows[] = [
            'npsn' => $npsn,
            'tahun_lulus' => $thLulus,
            'jumlah_lulusan' => $lulusan,
            'bekerja' => $bekerja,
            'masa_tunggu_kurang_3bulan' => (int) round($bekerja * mt_rand(30, 70) / 100),
            'sesuai_konsentrasi' => (int) round($bekerja * mt_rand(40, 80) / 100),
            'diatas_ump' => (int) round($bekerja * mt_rand(20, 60) / 100),
            'melanjutkan' => $lanjut,
            'wirausaha' => $wira,
            'keterangan' => $peluang(20) ? 'Data dummy uji' : null,
            'is_dummy' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    $ringkas['penelusuran_lulusan'] += count($rows);
    $insert('penelusuran_lulusan', $rows);

    if (($idx + 1) % 20 === 0) {
        echo "  " . ($idx + 1) . "/" . count($npsnList) . " sekolah...\n";
    }
}

$detik = round(microtime(true) - $startAll, 1);
echo "\nSelesai dalam {$detik}s. Jumlah baris dummy baru per tabel:\n";
foreach ($ringkas as $t => $n) {
    echo '  ' . str_pad($t, 24) . number_format($n, 0, ',', '.') . "\n";
}
echo "Total baris: " . number_format(array_sum($ringkas), 0, ',', '.') . "\n";
echo "Sekolah target: " . count($npsnList) . " (kecuali SMK N 7 Samarinda)\n";
