<?php
/**
 * Render halaman lewat kernel (tanpa HTTP/login) untuk uji cepat.
 * Simpan HTML ke /tmp/render/*.html dengan URL aset diarahkan ke file lokal.
 */
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$npsn = '30403017';
$user = App\Models\AkunSekolah::where('npsn', $npsn)->firstOrFail();
Illuminate\Support\Facades\Auth::guard('web')->setUser($user);

$pages = $argv[1] ?? 'upload,import/sekolah,import/profil,data-guru,rombel,mou-kerjasama,kompetensi-keahlian,profil-sekolah,data-industri,peserta-pkl,unit-produksi,penelusuran,alumni-bekerja,dashboard';
$dir = __DIR__ . '/../storage/app/private/render';
@mkdir($dir, 0777, true);

foreach (explode(',', $pages) as $page) {
    $page = trim($page);
    $request = Illuminate\Http\Request::create('/' . $page, 'GET');
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    $html = (string) $response->getContent();

    $title = preg_match('/<title>(.*?)<\/title>/s', $html, $m) ? trim($m[1]) : '';
    $rows = substr_count($html, '<tr');

    $name = str_replace(['/', '{', '}'], ['_', '', ''], $page);
    file_put_contents("{$dir}/{$name}.html", $html);

    printf("%-22s %s  title=%-40s tr=%d\n", $page, $status, mb_substr($title, 0, 40), $rows);
}
