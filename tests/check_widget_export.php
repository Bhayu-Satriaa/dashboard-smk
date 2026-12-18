<?php
/**
 * Uji export Excel drill-down widget super admin (provinsi / kab-kota / sekolah).
 * Pakai: php tests/check_widget_export.php [npsn]
 */
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$admin = Illuminate\Support\Facades\DB::table('super_admins')->first();
Illuminate\Support\Facades\Auth::guard('super_admin')->loginUsingId($admin->id);

$npsn = $argv[1] ?? '30403017';
$widgets = ['sekolah', 'siswa', 'pkl', 'ptk', 'industri', 'mou', 'alumni', 'prestasi'];
$gagal = 0;

$cek = function (string $label, string $url) use ($kernel, &$gagal) {
    $request = Illuminate\Http\Request::create($url, 'GET');
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    $ok = $status === 200;
    $bytes = 0;
    $rows = 0;
    $filename = '-';
    $valid = false;
    if ($ok) {
        $path = $response instanceof Symfony\Component\HttpFoundation\BinaryFileResponse
            ? $response->getFile()->getPathname()
            : null;
        if ($path !== null && is_file($path)) {
            $bytes = filesize($path);
            $filename = $response->headers->get('content-disposition') ?: '-';
            $zip = new ZipArchive();
            if ($zip->open($path) === true) {
                $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
                $rows = $sheet ? substr_count($sheet, '<row ') : 0;
                $valid = $sheet !== false;
                $zip->close();
            }
            // file dibersihkan oleh deleteFileAfterSend saat response dikirim
        }
        if (!$valid) {
            $ok = false;
        }
    }
    printf("%-46s %s  rows=%-7d bytes=%-9d %s\n", $label, $ok ? 'OK ' : 'ERR(' . $status . ')', $rows, $bytes, basename(trim($filename, '"')));
    if (!$ok) {
        $gagal++;
    }
};

foreach ($widgets as $w) {
    $cek("$w provinsi", "/super-admin/widget/$w/export");
    $cek("$w kota Samarinda", "/super-admin/widget/$w/export?kota=Samarinda");
    if ($w !== 'sekolah') {
        $cek("$w sekolah $npsn", "/super-admin/widget/$w/$npsn/export");
    }
}
$cek('mou sekolah belum-ada-nomor', "/super-admin/widget/mou/$npsn/export?nomor=belum");
$cek('ptk sekolah status asn', "/super-admin/widget/ptk/$npsn/export?status=asn");

echo $gagal === 0 ? "SEMUA OK\n" : "GAGAL: {$gagal}\n";
exit($gagal === 0 ? 0 : 1);
