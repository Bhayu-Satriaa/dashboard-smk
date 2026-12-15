<?php
/** Isi contoh prestasi siswa di snapshot SQLite (demo) + uji hitung agregat. */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => __DIR__ . '/../database/demo.sqlite']);
Illuminate\Support\Facades\DB::purge('sqlite');

$npsn = '30403017';
$sekolah = Illuminate\Support\Facades\DB::table('tabel_sekolah')->where('NPSN', $npsn)->first();
echo "sekolah: {$sekolah->NAMA_SEKOLAH} ({$sekolah->KAB_KOTA}, {$sekolah->STATUS})\n";

Illuminate\Support\Facades\DB::table('prestasi_siswa')->where('npsn', $npsn)->delete();

$rows = [
    ['nama_siswa' => 'ABDIE ESA PRATAMA', 'nisn' => '', 'nama_lomba' => 'LKS Teknik Komputer dan Jaringan', 'tingkat_lomba' => 'Provinsi', 'juara' => 'Juara 1', 'jenis_prestasi' => 'Akademik', 'tanggal' => '2026-05-12'],
    ['nama_siswa' => 'ABIL NUR RAHMAN', 'nisn' => '', 'nama_lomba' => 'Olimpiade Sains Nasional', 'tingkat_lomba' => 'Nasional', 'juara' => 'Juara 3', 'jenis_prestasi' => 'Akademik', 'tanggal' => '2026-08-20'],
    ['nama_siswa' => 'AFIFAH HISNA ALINSYIRAH', 'nisn' => '', 'nama_lomba' => 'Futsal Pelajar', 'tingkat_lomba' => 'Kab/Kota', 'juara' => 'Juara 2', 'jenis_prestasi' => 'Olahraga', 'tanggal' => '2026-03-04'],
    ['nama_siswa' => 'ADRIANO RESTU ALFARIZI', 'nisn' => '', 'nama_lomba' => 'Lomba Puisi', 'tingkat_lomba' => 'Kecamatan', 'juara' => 'Harapan 1', 'jenis_prestasi' => 'Seni', 'tanggal' => '2025-11-09'],
];
foreach ($rows as $r) {
    Illuminate\Support\Facades\DB::table('prestasi_siswa')->insert($r + ['npsn' => $npsn, 'created_at' => now(), 'updated_at' => now()]);
}
echo "insert: " . count($rows) . " baris\n";
echo "total di db: " . Illuminate\Support\Facades\DB::table('prestasi_siswa')->where('npsn', $npsn)->count() . "\n";

// hitung agregat seperti controller super admin
$agregat = Illuminate\Support\Facades\DB::table('prestasi_siswa as p')
    ->join('tabel_sekolah as s', 's.NPSN', '=', 'p.npsn')
    ->where('p.npsn', $npsn)
    ->select('s.KAB_KOTA', 's.STATUS', 'p.tingkat_lomba', 'p.juara', 'p.jenis_prestasi')
    ->get();
echo "agregat rows: {$agregat->count()}\n";
echo "tingkat: " . json_encode($agregat->countBy('tingkat_lomba')->all()) . "\n";
echo "juara: " . json_encode($agregat->countBy('juara')->all()) . "\n";
echo "jenis: " . json_encode($agregat->map(fn ($r) => $r->jenis_prestasi ?: 'Lainnya')->countBy()->all()) . "\n";
