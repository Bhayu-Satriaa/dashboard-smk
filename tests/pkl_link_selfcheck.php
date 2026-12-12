<?php
// Uji alur nyata: unggah daftar_pd lalu file sekolah, cek PKL tersambung ke siswa.
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\DapodikModuleController;
use App\Http\Controllers\PesertaDidikAktifExcelImportController;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->setUser($user);
$session = app('session.store');
$session->start();

function kirim(string $url, array $payload, ?string $path = null, ?string $name = null)
{
    $files = [];
    if ($path) {
        $files['file'] = new UploadedFile($path, $name, null, null, true);
    }
    $req = Request::create($url, 'POST', $payload, [], $files);
    $req->setLaravelSession(app('session.store'));
    app()->instance('request', $req);

    return $req;
}

// --- 1. daftar_pd
$daftar = __DIR__ . '/../data-excel/incoming/daftar_pd_2026-12-10.xlsx';
$req = kirim('/peserta-aktif/import-excel/preview', ['tahun' => '2026/2027'], $daftar, basename($daftar));

(new PesertaDidikAktifExcelImportController())->preview($req);

$req2 = kirim('/peserta-aktif/import-excel/store', ['tahun' => '2026/2027']);
(new PesertaDidikAktifExcelImportController())->store();
echo 'SISWA: ' . session('success') . PHP_EOL;
printf("  di DB: %d siswa\n", DB::table('peserta_didik_aktif')->where('npsn', '30403017')->count());

// --- 2. file sekolah (PKL)
$sekolah = __DIR__ . '/../data-excel/incoming/sekolah_2026-09-26.xlsx';
$req3 = kirim('/import/sekolah', ['tahun' => '2026/2027'], $sekolah, basename($sekolah));
(new DapodikModuleController())->importPreview($req3, 'sekolah');
(new DapodikModuleController())->importStore('sekolah');
echo PHP_EOL . 'SEKOLAH: ' . session('success') . PHP_EOL;

// --- 3. hasil sambungan
$total = DB::table('peserta_didik_pkl')->where('npsn', '30403017')->count();
$tersambung = DB::table('peserta_didik_pkl')->where('npsn', '30403017')->whereNotNull('peserta_didik_id')->count();
$punyaNisn = DB::table('peserta_didik_pkl')->where('npsn', '30403017')->whereNotNull('nisn')->count();

printf(
    PHP_EOL . "PKL: %d baris | tersambung ke siswa: %d (%.1f%%) | punya NISN: %d\n",
    $total, $tersambung, $total > 0 ? $tersambung / $total * 100 : 0, $punyaNisn
);

foreach (DB::table('peserta_didik_pkl')->where('npsn', '30403017')->whereNull('peserta_didik_id')->get(['nama_peserta', 'rombel']) as $r) {
    echo '  tanpa siswa: ' . $r->nama_peserta . ' (' . $r->rombel . ')' . PHP_EOL;
}

echo PHP_EOL . 'Contoh 3 baris tersambung:' . PHP_EOL;
foreach (DB::table('peserta_didik_pkl')->where('npsn', '30403017')->whereNotNull('peserta_didik_id')->limit(3)->get(['nama_peserta', 'nisn', 'kelas', 'konsentrasi_keahlian', 'peserta_didik_id']) as $r) {
    printf("  %-28s nisn=%s kelas=%s kons=%s id=%d\n", $r->nama_peserta, $r->nisn, $r->kelas, $r->konsentrasi_keahlian, $r->peserta_didik_id);
}