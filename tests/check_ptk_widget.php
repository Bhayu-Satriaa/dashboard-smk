<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Illuminate\Support\Facades\Auth::guard('web')->setUser($user);

foreach (['/data-guru', '/data-guru?jenis=guru', '/data-guru?status=pppk', '/data-guru?jenis=tendik&status=honor'] as $uri) {
    $req = Illuminate\Http\Request::create($uri, 'GET');
    $res = $kernel->handle($req);
    $html = (string) $res->getContent();
    preg_match('/<title>(.*?)<\/title>/s', $html, $m);
    preg_match('/([0-9.\x{00a0}]+)\s*ptk/su', strip_tags($html), $n);
    preg_match('/Filter: ([^<]+)/', $html, $f);
    printf("%-40s %d  title=%-24s chip=%s\n", $uri, $res->getStatusCode(), trim($m[1] ?? ''), trim($f[1] ?? '-'));
}
