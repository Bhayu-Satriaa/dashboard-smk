<?php
/** Uji widget + export statistik tracer (sudah mengisi / belum / persen) 3 level. */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$admin = Illuminate\Support\Facades\DB::table('super_admins')->first();
Illuminate\Support\Facades\Auth::guard('super_admin')->loginUsingId($admin->id);

$gagal = 0;
$get = fn ($url) => $kernel->handle(Illuminate\Http\Request::create($url, 'GET'));
$cekHtml = function (string $url, array $harus) use ($get, &$gagal) {
    $res = $get($url);
    $html = (string) $res->getContent();
    $ok = $res->getStatusCode() === 200;
    foreach ($harus as $h) {
        if (!str_contains($html, $h)) {
            $ok = false;
        }
    }
    printf("%-52s %s  %s\n", $url, $ok ? 'OK' : 'GAGAL', implode('|', $harus));
    if (!$ok) $gagal++;
};
$cekXlsx = function (string $url, int $harapBaris, string $harapHeader) use ($get, &$gagal) {
    $res = $get($url);
    $rows = 0; $headerOk = false;
    if ($res instanceof Symfony\Component\HttpFoundation\BinaryFileResponse) {
        $path = $res->getFile()->getPathname();
        if (is_file($path)) {
            $zip = new ZipArchive();
            if ($zip->open($path) === true) {
                $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
                $rows = $sheet ? substr_count($sheet, '<row ') : 0;
                $headerOk = $sheet !== false && str_contains($sheet, $harapHeader);
                $zip->close();
            }
        }
    }
    $ok = $res->getStatusCode() === 200 && $rows === $harapBaris && $headerOk;
    printf("%-52s %s  rows=%d (harap %d) header=%s\n", $url, $ok ? 'OK' : 'GAGAL', $rows, $harapBaris, $headerOk ? 'ada' : 'HILANG');
    if (!$ok) $gagal++;
};

$cekHtml('/super-admin/widget/tracer', ['Total lulusan', 'Sudah mengisi tracer', 'Belum mengisi', 'Persentase pengisian']);
$cekHtml('/super-admin/widget/tracer?kota=Samarinda', ['Sekolah di Samarinda', 'Persen']);
$cekHtml('/super-admin/widget/tracer/30403017', ['Persentase pengisian', 'Sudah mengisi', 'Belum mengisi']);
$cekHtml('/super-admin/widget/tracer?search=samarinda', ['Hasil pencarian kab/kota']);

$npsnSamarinda = Illuminate\Support\Facades\DB::table('tabel_sekolah')->where('KAB_KOTA', 'like', '%Samarinda%')->pluck('NPSN');
$hariLulusanSmk7 = Illuminate\Support\Facades\DB::table('penelusuran_lulusan')->where('npsn', '30403017')->count();
$cekXlsx('/super-admin/widget/tracer/export', 109, 'Persen Pengisian');
$cekXlsx('/super-admin/widget/tracer/export?kota=Samarinda', $npsnSamarinda->count() + 1, 'Belum Mengisi');
$cekXlsx('/super-admin/widget/tracer/30403017/export', $hariLulusanSmk7 + 1, 'Tahun Lulus');

echo $gagal === 0 ? "SEMUA OK\n" : "GAGAL: {$gagal}\n";
exit($gagal === 0 ? 0 : 1);
