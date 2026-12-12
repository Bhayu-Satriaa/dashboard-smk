<?php
// Uji hitung rekap dari responden + tampilkan angka per tahun.
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PenelusuranLulusanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->setUser($user);
$session = app('session.store');
$session->start();

$req = Request::create('/penelusuran/hitung', 'POST');
$req->setLaravelSession($session);
app()->instance('request', $req);

$resp = (new PenelusuranLulusanController())->hitungDariResponden();
echo 'HASIL: ' . (session('success') ?? json_encode(session('errors')?->all())) . PHP_EOL . PHP_EOL;

$rows = DB::table('penelusuran_lulusan')->where('npsn', '30403017')->orderByDesc('tahun_lulus')->get();
foreach ($rows as $r) {
    printf(
        "%d | lulusan=%-4d bekerja=%-4d tunggu=%-4d selaras=%-4d ump=%-3d lanjut=%-4d wira=%-4d\n",
        $r->tahun_lulus, $r->jumlah_lulusan, $r->bekerja, $r->masa_tunggu_kurang_3bulan,
        $r->sesuai_konsentrasi, $r->diatas_ump, $r->melanjutkan, $r->wirausaha
    );
}

echo PHP_EOL . 'Cek silang dari alumni_bekerja:' . PHP_EOL;
foreach ([2023, 2024, 2025] as $y) {
    $q = DB::table('alumni_bekerja')->where('npsn', '30403017')->where('tahun_lulus', (string) $y);
    printf(
        "  %d responden=%-4d bekerja=%-4d selaras=%-4d ump=%-3d lanjut=%-4d wira=%-4d\n",
        $y,
        (clone $q)->count(),
        (clone $q)->whereIn('status', ['Bekerja', 'Melanjutkan Studi sambil Bekerja'])->count(),
        (clone $q)->whereIn('sesuai_keahlian', ['Selaras', 'Sangat Selaras'])->count(),
        (clone $q)->where('penghasilan_diatas_umr', 'Sama dengan atau lebih dari UMP')->count(),
        (clone $q)->where('status', 'like', 'Melanjutkan Studi%')->count(),
        (clone $q)->where('status', 'like', '%Wirausaha%')->count(),
    );
}