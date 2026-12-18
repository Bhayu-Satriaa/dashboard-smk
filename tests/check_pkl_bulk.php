<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\AkunSekolah;
use App\Models\PesertaDidikPkl;
use App\Http\Controllers\PesertaDidikPklController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = AkunSekolah::where('npsn','30403017')->firstOrFail();
Auth::guard('web')->setUser($user);
$rows = PesertaDidikPkl::where('npsn','30403017')->orderBy('id')->limit(2)->get();
$ok = true;
if ($rows->count() < 2) { echo "GAGAL: butuh 2 baris PKL\n"; exit(1); }
$ids = $rows->pluck('id')->all();
DB::beginTransaction();
try {
    $req = Request::create('/peserta-pkl/bulk-update', 'POST', [
        'ids' => $ids,
        'status' => 'Selesai',
        'tanggal_mulai' => '2026-01-05',
        'tanggal_selesai' => '2026-03-05',
    ]);
    $res = (new PesertaDidikPklController)->bulkUpdate($req);
    $after = PesertaDidikPkl::whereIn('id',$ids)->get();
    $ok = $after->every(fn($r) => $r->status === 'Selesai' && $r->tanggal_mulai === '2026-01-05' && $r->tanggal_selesai === '2026-03-05');
    echo ($ok ? "OK   " : "GAGAL ") . "bulk update 2 baris PKL (status + tanggal)\n";
    // route terdaftar
    $route = collect(app('router')->getRoutes())->first(fn($r) => $r->getName() === 'peserta-pkl.bulk-update');
    echo ($route ? "OK   " : "GAGAL ") . "route peserta-pkl.bulk-update terdaftar\n";
} catch (Throwable $e) {
    echo "GAGAL: " . $e->getMessage() . "\n";
    $ok = false;
} finally {
    DB::rollBack();
}
echo $ok ? "SEMUA OK\n" : "GAGAL\n";
