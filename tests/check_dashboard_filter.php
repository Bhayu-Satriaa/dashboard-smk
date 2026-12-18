<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$admin = Illuminate\Support\Facades\DB::table('super_admins')->first();
Illuminate\Support\Facades\Auth::guard('super_admin')->loginUsingId($admin->id);
$gagal = 0;
$ok = function ($l,$c) use (&$gagal){ echo ($c?'OK   ':'GAGAL')." $l\n"; if(!$c)$gagal++; };

$res = $kernel->handle(Illuminate\Http\Request::create('/super-admin/dashboard?format=json', 'GET'));
$json = json_decode($res->getContent(), true);
$ok('json superadmin 200', $res->getStatusCode() === 200 && is_array($json));
$ok('json punya kartu/chart', isset($json['kartu'], $json['chartKota'], $json['chartStatus'], $json['chartTren'], $json['chartTop'], $json['laporan']));
$res2 = $kernel->handle(Illuminate\Http\Request::create('/super-admin/dashboard?format=json&kota=Samarinda&tahun_ajaran=2026/2027', 'GET'));
$json2 = json_decode($res2->getContent(), true);
$ok('filter kota+TA: laporan <= semua', $res2->getStatusCode() === 200 && count($json2['laporan']) <= count($json['laporan']));
$ok('TA filter tidak meng-nol-kan Responden Alumni', ($json2['kartu'][6]['nilai'] ?? 0) > 0 && ($json2['chartStatus'][0]['n'] ?? 0) > 0 || array_sum(array_column($json2['chartStatus'],'n')) === array_sum(array_column($json['chartStatus'],'n')));
$resTl = $kernel->handle(Illuminate\Http\Request::create('/super-admin/dashboard?format=json&dari=2025&sampai=2025', 'GET'));
$jt = json_decode($resTl->getContent(), true);
$ok('filter tahun lulus 2025: tren hanya 2025 + status berubah', $resTl->getStatusCode() === 200 && count($jt['chartTren']) === 1 && ($jt['chartTren'][0]['nama'] ?? '') === '2025' && array_sum(array_column($jt['chartStatus'],'n')) < array_sum(array_column($json['chartStatus'],'n')));

// operator json
$user = App\Models\AkunSekolah::where('npsn','30403017')->firstOrFail();
Illuminate\Support\Facades\Auth::guard('super_admin')->logout();
Illuminate\Support\Facades\Auth::guard('web')->setUser($user);
$res3 = $kernel->handle(Illuminate\Http\Request::create('/dashboard?format=json', 'GET'));
$j3 = json_decode($res3->getContent(), true);
$ok('json operator 200 + cards/sebaran', $res3->getStatusCode() === 200 && isset($j3['cards'], $j3['sebaran'], $j3['pklStats'], $j3['alumniStats']));
$res4 = $kernel->handle(Illuminate\Http\Request::create('/dashboard?format=json&tahun_ajaran=2026/2027&tahun_lulus=2025', 'GET'));
$j4 = json_decode($res4->getContent(), true);
$ok('operator filter TA+lulusan jalan', $res4->getStatusCode() === 200 && isset($j4['cards']['alumni']));

// TA lama tanpa data: KPI 0, sebaran kosong, tracer numerik (bukan NaN)
$res5 = $kernel->handle(Illuminate\Http\Request::create('/dashboard?format=json&tahun_ajaran=2022/2023', 'GET'));
$j5 = json_decode($res5->getContent(), true);
$ok('TA 2022/2023: siswa 0, sebaran []', $res5->getStatusCode() === 200 && ($j5['cards']['aktif'] ?? -1) === 0 && ($j5['sebaran'] ?? null) === []);
$ok('TA 2022/2023: tracer_persen numerik & bukan NaN', is_numeric($j5['cards']['tracer_persen'] ?? 'x'));

echo $gagal===0 ? "SEMUA OK\n" : "GAGAL: $gagal\n";
exit($gagal===0?0:1);
