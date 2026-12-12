<?php
// Uji input manual: mengulang, berhenti, mutasi, guru magang, guru tamu, unit produksi.
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\GuruMagangIndustriController;
use App\Http\Controllers\GuruTamuController;
use App\Http\Controllers\PesertaDidikBerhentiController;
use App\Http\Controllers\PesertaDidikMengulangController;
use App\Http\Controllers\PesertaDidikMutasiController;
use App\Http\Controllers\UnitProduksiTefaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->setUser($user);
$session = app('session.store');
$session->start();

// tabel => [controller, payload, kolom pencarian nama]
$cases = [
    ['peserta_didik_mengulang', PesertaDidikMengulangController::class, 'nama_peserta', [
        'nama_peserta' => 'UJI MENGULANG', 'kelas' => 'X',
        'konsentrasi_keahlian' => 'TJKT', 'alasan' => 'uji otomatis',
        'tahun_ajaran' => 2026, 'status' => 'Mengulang',
    ]],
    ['peserta_didik_berhenti', PesertaDidikBerhentiController::class, 'nama_peserta', [
        'nama_peserta' => 'UJI BERHENTI', 'kelas' => 'X',
        'konsentrasi_keahlian' => 'DKV', 'alasan' => 'uji otomatis',
        'tahun_ajaran' => 2026, 'status' => 'Berhenti',
    ]],
    ['peserta_didik_mutasi', PesertaDidikMutasiController::class, 'nama_peserta', [
        'nama_peserta' => 'UJI MUTASI', 'kelas' => 'XI',
        'konsentrasi_keahlian' => 'PPLG', 'jenis_mutasi' => 'Masuk',
        'sekolah_asal_tujuan' => 'SMK Uji', 'alasan' => 'uji otomatis',
        'tahun_ajaran' => '2026/2027',
    ]],
    ['guru_magang_industri', GuruMagangIndustriController::class, 'nama_guru', [
        'nama_guru' => 'UJI GURU MAGANG', 'nama_perusahaan' => 'PT Uji',
        'alamat_perusahaan' => 'Jl. Uji', 'kab_kota_perusahaan' => 'Samarinda',
        'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '3 bulan',
    ]],
    ['guru_tamu', GuruTamuController::class, 'nama_guru_tamu', [
        'nama_guru_tamu' => 'UJI GURU TAMU', 'tahun' => 2026,
        'kebutuhan_guru_tamu' => 'TKJ', 'jumlah_guru_tamu' => 2,
        'jumlah_capaian_pembelajaran' => 4, 'jumlah_jam_pelajaran' => 12,
    ]],
    ['unit_produksi_tefa', UnitProduksiTefaController::class, 'nama_unit_produksi', [
        'nama_unit_produksi' => 'UJI UNIT PRODUKSI',
        'kompetensi_keahlian' => 'TJKT', 'kelompok_produksi' => 'Uji', 'jenis' => 'UP',
    ]],
];

$gagal = 0;
foreach ($cases as [$table, $controller, $namaCol, $payload]) {
    $before = DB::table($table)->where('npsn', '30403017')->count();

    $request = Request::create('/', 'POST', $payload);
    $request->setLaravelSession($session);
    app()->instance('request', $request);

    try {
        (new $controller())->store($request);
    } catch (\Throwable $e) {
        printf("%-24s GAGAL: %s\n", $table, mb_substr($e->getMessage(), 0, 130));
        $gagal++;
        continue;
    }

    $after = DB::table($table)->where('npsn', '30403017')->count();
    $ok = $after > $before;
    printf("%-24s %d -> %d  %s\n", $table, $before, $after, $ok ? 'OK' : 'TIDAK BERTAMBAH');
    if (!$ok) {
        $gagal++;
    }

    DB::table($table)->where('npsn', '30403017')->where($namaCol, 'like', 'UJI %')->delete();
}

echo PHP_EOL . ($gagal === 0 ? "SEMUA INPUT MANUAL OK" : "ADA {$gagal} MASALAH") . PHP_EOL . PHP_EOL;

echo "Jumlah akhir (data uji harus bersih):" . PHP_EOL;
foreach ($cases as [$table, , $namaCol]) {
    printf("  %-26s %d\n", $table, DB::table($table)->where('npsn', '30403017')->count());
}
