<?php
/** Uji filter rentang tahun statistik alumni super admin. */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$admin = Illuminate\Support\Facades\DB::table('super_admins')->first();
Illuminate\Support\Facades\Auth::guard('super_admin')->loginUsingId($admin->id);

foreach ([
    '/super-admin/statistik/alumni/30403017',
    '/super-admin/statistik/alumni/30403017?dari=2023&sampai=2024',
    '/super-admin/statistik/alumni/30403017?dari=2024&sampai=2023',
    '/super-admin/statistik/alumni/30403017?dari=2025',
    '/super-admin/statistik/alumni/30403017?dari=2029',
] as $url) {
    $request = Illuminate\Http\Request::create($url, 'GET');
    $response = $kernel->handle($request);
    $html = (string) $response->getContent();
    $status = $response->getStatusCode();
    // ambil STATS JSON + label rentang
    preg_match('/const STATS = (\{.*?\});/s', $html, $m1);
    preg_match('/const RENTANG = "(.*?)";/', $html, $m2);
    preg_match('/const DETAIL = (\[.*?\]);\nconst RENTANG/s', $html, $m3);
    $stats = $m1 ? json_decode($m1[1], true) : null;
    $detail = $m3 ? json_decode($m3[1], true) : null;
    printf("%-55s %s  rentang=%-10s total=%-4s bekerja=%-4s kuliah=%-4s detail=%d\n",
        $url, $status, $m2[1] ?? '-', $stats['total'] ?? '?', $stats['bekerja'] ?? '?', $stats['kuliah'] ?? '?', is_array($detail) ? count($detail) : -1);
}
