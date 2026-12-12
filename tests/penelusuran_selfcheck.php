<?php
// Uji simpan + muat rekap penelusuran lulusan.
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

$payload = [
    'tahun' => [2026, 2025, 2024, 2023, 2022],
    'jumlah_lulusan' => [0, 280, 300, 260, 250],
    'bekerja' => [0, 120, 150, 110, 100],
    'masa_tunggu_kurang_3bulan' => [0, 60, 80, 55, 48],
    'sesuai_konsentrasi' => [0, 90, 110, 80, 70],
    'diatas_ump' => [0, 70, 95, 65, 58],
    'melanjutkan' => [0, 100, 110, 95, 90],
    'wirausaha' => [0, 30, 35, 28, 25],
];

$req = Request::create('/penelusuran', 'POST', $payload);
$req->setLaravelSession($session);
app()->instance('request', $req);

(new PenelusuranLulusanController())->store($req);

$rows = DB::table('penelusuran_lulusan')->where('npsn', '30403017')->orderByDesc('tahun_lulus')->get();
echo "tersimpan: " . $rows->count() . " tahun\n";
foreach ($rows as $r) {
    printf(
        "  %d | lulusan=%-4d bekerja=%-4d tunggu=%-3d sesuai=%-3d ump=%-3d lanjut=%-4d wira=%-3d\n",
        $r->tahun_lulus, $r->jumlah_lulusan, $r->bekerja, $r->masa_tunggu_kurang_3bulan,
        $r->sesuai_konsentrasi, $r->diatas_ump, $r->melanjutkan, $r->wirausaha
    );
}

$total = DB::table('penelusuran_lulusan')->where('npsn', '30403017')->sum('jumlah_lulusan');
$bekerja = DB::table('penelusuran_lulusan')->where('npsn', '30403017')->sum('bekerja');
printf("total lulusan=%d bekerja=%d (%.1f%%)\n", $total, $bekerja, $total > 0 ? $bekerja / $total * 100 : 0);

// render halaman
$view = (new PenelusuranLulusanController())->index(Request::create('/penelusuran', 'GET'));
$html = $view->render();
echo "render: " . strlen($html) . " bytes | ada 2025: " . (str_contains($html, '2025') ? 'ya' : 'tidak') . "\n";
