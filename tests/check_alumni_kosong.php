<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$admin = Illuminate\Support\Facades\DB::table('super_admins')->first();
Illuminate\Support\Facades\Auth::guard('super_admin')->loginUsingId($admin->id);

$npsn = '30403017';
$aci = fn ($url) => $kernel->handle(Illuminate\Http\Request::create($url, 'GET'));
$html = (string) $aci("/super-admin/widget/alumni/$npsn")->getContent();
preg_match('/Tidak diisi<!--.*?|Tidak diisi\s*<span[^>]*>([^<]+)/s', $html, $m);
echo 'chip Tidak diisi ada: ' . (str_contains($html, 'Tidak diisi') ? 'YA' : 'TIDAK') . "\n";

$html2 = (string) $aci("/super-admin/widget/alumni/$npsn?status=kosong")->getContent();
preg_match('/(\d+) baris/', $html2, $m2);
echo 'baris halaman status=kosong: ' . ($m2[1] ?? '?') . "\n";

$res = $aci("/super-admin/widget/alumni/$npsn/export?status=kosong");
$path = $res instanceof Symfony\Component\HttpFoundation\BinaryFileResponse ? $res->getFile()->getPathname() : null;
$rows = 0;
if ($path && is_file($path)) {
    $zip = new ZipArchive();
    $zip->open($path);
    $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
    $rows = substr_count($sheet, '<row ');
    $zip->close();
}
echo "export status=kosong: status={$res->getStatusCode()} rows=$rows (harap 6 = 5 data + header)\n";
