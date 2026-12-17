<?php
/** Uji dashboard super admin: filter rentang tahun + data export. */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$admin = Illuminate\Support\Facades\DB::table('super_admins')->first();
Illuminate\Support\Facades\Auth::guard('super_admin')->loginUsingId($admin->id);

foreach ([
    '/super-admin/dashboard',
    '/super-admin/dashboard?dari=2023&sampai=2024',
    '/super-admin/dashboard?kota=Samarinda&dari=2025&sampai=2025',
    '/super-admin/dashboard?dari=2024&sampai=2023',
] as $url) {
    $res = $kernel->handle(Illuminate\Http\Request::create($url, 'GET'));
    $html = (string) $res->getContent();
    preg_match('/const RENTANG = "(.*?)";/', $html, $m);
    preg_match('/const RINGKASAN = (\{.*?\});/s', $html, $r);
    preg_match('/const LAPORAN = (\[.*?\]);\n/s', $html, $l);
    preg_match('/const TREN = (\{.*?\});/s', $html, $t);
    $ring = $r ? json_decode($r[1], true) : [];
    $lap = $l ? json_decode($l[1], true) : [];
    $tren = $t ? json_decode($t[1], true) : [];
    $tot = array_sum(array_map(fn ($x) => $x['alumni'], $lap));
    printf("%-52s %s rentang=%-10s alumni=%s lulusan=%s tren=%s lap=%d totAlumniLap=%d export=%s\n",
        $url, $res->getStatusCode(), $m[1] ?? '-', $ring['alumni'] ?? '?', $ring['lulusan'] ?? '?',
        json_encode($tren), count($lap), $tot, str_contains($html, 'exportDashboardExcel') ? 'ada' : 'TIDAK');
}
