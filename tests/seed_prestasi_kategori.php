<?php
/** Isi contoh kategori (akademik/non-akademik) di snapshot SQLite untuk uji filter. */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => __DIR__ . '/../database/demo.sqlite']);
Illuminate\Support\Facades\DB::purge('sqlite');

$npsn = '30403017';
$map = [
    'LKS Teknik Komputer dan Jaringan' => 'Akademik',
    'Olimpiade Sains Nasional' => 'Akademik',
    'Futsal Pelajar' => 'Non-akademik',
    'Lomba Puisi' => 'Non-akademik',
];
foreach ($map as $lomba => $kat) {
    Illuminate\Support\Facades\DB::table('prestasi_siswa')
        ->where('npsn', $npsn)->where('nama_lomba', $lomba)->update(['kategori' => $kat]);
}
$rows = Illuminate\Support\Facades\DB::table('prestasi_siswa')->where('npsn', $npsn)->get(['nama_siswa', 'nama_lomba', 'kategori']);
foreach ($rows as $r) echo "{$r->nama_siswa} | {$r->nama_lomba} | {$r->kategori}\n";
echo "akademik=" . Illuminate\Support\Facades\DB::table('prestasi_siswa')->where('npsn', $npsn)->where('kategori', 'Akademik')->count()
   . " nonakademik=" . Illuminate\Support\Facades\DB::table('prestasi_siswa')->where('npsn', $npsn)->where('kategori', 'Non-akademik')->count() . "\n";
