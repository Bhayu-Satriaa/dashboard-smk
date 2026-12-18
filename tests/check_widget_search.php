<?php
/** Uji pencarian di halaman drill-down widget + export mengikuti pencarian. */
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$admin = Illuminate\Support\Facades\DB::table('super_admins')->first();
Illuminate\Support\Facades\Auth::guard('super_admin')->loginUsingId($admin->id);

$gagal = 0;
$cekHtml = function (string $url, string $harusAda, string $tidakAda = '') use ($kernel, &$gagal) {
    $res = $kernel->handle(Illuminate\Http\Request::create($url, 'GET'));
    $html = (string) $res->getContent();
    $ok = $res->getStatusCode() === 200
        && ($harusAda === '' || str_contains($html, $harusAda))
        && ($tidakAda === '' || !str_contains($html, $tidakAda));
    printf("%-58s %s  status=%d\n", $url, $ok ? 'OK' : 'GAGAL', $res->getStatusCode());
    if (!$ok) $gagal++;
};
$cekBaris = function (string $url, int $baris) use ($kernel, &$gagal) {
    $res = $kernel->handle(Illuminate\Http\Request::create($url, 'GET'));
    $ok = $res->getStatusCode() === 200 && $res instanceof Symfony\Component\HttpFoundation\BinaryFileResponse;
    $rows = 0;
    if ($res instanceof Symfony\Component\HttpFoundation\BinaryFileResponse) {
        $path = $res->getFile()->getPathname();
        $zip = new ZipArchive();
        if ($zip->open($path) === true) {
            $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
            $rows = $sheet ? substr_count($sheet, '<row ') : 0;
            $zip->close();
        }
    }
    $ok = $ok && $rows === $baris + 1; // + baris header
    printf("%-58s %s  rows=%d (harap %d)\n", $url, $ok ? 'OK' : 'GAGAL', $rows, $baris + 1);
    if (!$ok) $gagal++;
};

$cekHtml('/super-admin/widget/mou', 'name="search"');
$cekHtml('/super-admin/widget/mou?search=samarinda', 'Samarinda');
$cekHtml('/super-admin/widget/mou?kota=Samarinda&search=SMK%20Negeri%207', 'SMK Negeri 7 Samarinda');
$cekHtml('/super-admin/widget/mou?kota=Samarinda&search=zzzz', 'Tidak ada sekolah yang cocok');

// export ikut pencarian — ekspektasi dihitung dari DB (demo & VPS beda isi)
$npsnSamarinda = Illuminate\Support\Facades\DB::table('tabel_sekolah')
    ->where('KAB_KOTA', 'like', '%Samarinda%')->pluck('NPSN')->all();
$harap1 = Illuminate\Support\Facades\DB::table('mou_kerjasama')->whereIn('npsn', $npsnSamarinda)->count();
$harap2 = Illuminate\Support\Facades\DB::table('mou_kerjasama')->where('npsn', '30403017')->count();
$cekBaris('/super-admin/widget/mou/export?search=samarinda', $harap1);
$cekBaris('/super-admin/widget/mou/export?kota=Samarinda&search=SMK%20Negeri%207', $harap2);
$cekBaris('/super-admin/widget/mou/export?kota=Samarinda&search=zzzz', 0);

echo $gagal === 0 ? "SEMUA OK\n" : "GAGAL: {$gagal}\n";
exit($gagal === 0 ? 0 : 1);
