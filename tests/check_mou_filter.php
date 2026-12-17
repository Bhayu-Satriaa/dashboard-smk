<?php
/** Uji filter MoU: default (punya) vs ?mou=semua. */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Illuminate\Support\Facades\Auth::guard('web')->setUser($user);

foreach ([
    '/mou-kerjasama',
    '/mou-kerjasama?mou=ada',
    '/mou-kerjasama?mou=belum',
    '/mou-kerjasama?mou=semua',
    '/mou-kerjasama?mou=semua&search=Telkom',
] as $url) {
    $res = $kernel->handle(Illuminate\Http\Request::create($url, 'GET'));
    $html = (string) $res->getContent();
    preg_match('/small muted mono">\s*(?:2026\/2027 · )?([^<]+)</', $html, $m);
    preg_match('/<tbody>(.*?)<\/tbody>/s', $html, $tb);
    $rows = substr_count($tb[1] ?? '', '<tr');
    $punyaNama = preg_match_all('/<td class="strong">([^<]+)<\/td>/', $tb[1] ?? '', $mm) ? array_slice($mm[1], 0, 3) : [];
    printf("%-42s %s  counter=%-14s rows=%-3d contoh=%s\n", $url, $res->getStatusCode(), trim($m[1] ?? '-'), $rows, implode(', ', $punyaNama));
}
