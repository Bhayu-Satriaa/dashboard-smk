<?php
// Audit ulang semua revisi: pastikan benar-benar ada di halaman, bukan cuma di kode.
require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\GuruMagangIndustriController;
use App\Http\Controllers\GuruTamuController;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = App\Models\AkunSekolah::where('npsn', '30403017')->firstOrFail();
Auth::guard('web')->setUser($user);
$session = app('session.store');
$session->start();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

function halaman($kernel, string $url): string
{
    return (string) $kernel->handle(Request::create($url, 'GET'))->getContent();
}

function req(array $data = [], array $files = [])
{
    $r = Request::create('/', 'POST', $data, [], $files);
    $r->setLaravelSession(app('session.store'));
    app()->instance('request', $r);

    return $r;
}

function pdf(string $nama): UploadedFile
{
    $p = sys_get_temp_dir() . '/' . $nama;
    file_put_contents($p, "%PDF-1.4\n%%EOF");

    return new UploadedFile($p, $nama, 'application/pdf', null, true);
}

$hasil = [];
$cek = function (string $label, bool $ok, string $bukti = '') use (&$hasil) {
    $hasil[] = [$label, $ok, $bukti];
    printf("%-46s %s %s\n", $label, $ok ? 'OK  ' : 'BELUM', $bukti);
};

echo "=== 1. FILTER PTK ===\n";
$target = ['' => 76, '?status=pppk' => 42, '?status=pppk-paruh' => 2, '?status=asn' => 23, '?status=honor' => 9];
foreach ($target as $q => $harap) {
    $h = halaman($kernel, '/data-guru' . $q);
    preg_match('/([\d\.]+)\s*PTK/', $h, $m);
    $dapat = (int) str_replace('.', '', $m[1] ?? 0);
    $cek('filter status ' . ($q ?: 'semua'), $dapat === $harap, "{$dapat} PTK (harap {$harap})");
}

echo "\n=== 2. GURU MAGANG: periode wajib + berkas ===\n";
$h = halaman($kernel, '/guru-magang/create');
$cek('form punya tanggal_mulai & selesai wajib',
    str_contains($h, 'name="tanggal_mulai"') && str_contains($h, 'name="tanggal_selesai"') && substr_count($h, 'type="date"') === 2);
$cek('form punya input surat_tugas & sertifikat',
    str_contains($h, 'name="surat_tugas"') && str_contains($h, 'name="sertifikat"'));

$req = req([
    'nama_guru' => 'AUDIT MAGANG', 'nama_perusahaan' => 'PT Audit',
    'alamat_perusahaan' => 'Jl. Audit', 'kab_kota_perusahaan' => 'Samarinda',
    'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '3 bulan',
    'tanggal_mulai' => '2026-07-01', 'tanggal_selesai' => '2026-09-30',
], ['surat_tugas' => pdf('audit-surat.pdf'), 'sertifikat' => pdf('audit-sertifikat.pdf')]);
(new GuruMagangIndustriController())->store($req);
$m = DB::table('guru_magang_industri')->where('npsn', '30403017')->where('nama_guru', 'AUDIT MAGANG')->first();
$cek('simpan magang + 2 berkas', $m && $m->surat_tugas && $m->sertifikat && $m->tanggal_mulai,
    $m ? 'mulai ' . $m->tanggal_mulai . ' · berkas ada' : 'gagal');

$h = halaman($kernel, '/guru-magang');
$cek('halaman daftar tampilkan periode & berkas',
    str_contains($h, 'Periode magang') && str_contains($h, 'Surat tugas'));
$h = halaman($kernel, '/guru-magang/' . ($m->id ?? 0) . '/edit');
$cek('halaman edit memuat tanggal + berkas',
    str_contains($h, 'name="tanggal_mulai"') && str_contains($h, 'Lihat surat tugas tersimpan'));

// wajib tanggal
$gagalTanggal = false;
try {
    (new GuruMagangIndustriController())->store(req([
        'nama_guru' => 'AUDIT TANPA TANGGAL', 'nama_perusahaan' => 'PT', 'alamat_perusahaan' => 'Jl',
        'kab_kota_perusahaan' => 'Samarinda', 'provinsi_perusahaan' => 'Kaltim', 'durasi_magang' => '2 bulan',
    ]));
} catch (Illuminate\Validation\ValidationException $e) {
    $gagalTanggal = true;
}
$cek('tanggal kosong ditolak validasi', $gagalTanggal);

echo "\n=== 3. GURU TAMU: materi + dokumentasi ===\n";
$h = halaman($kernel, '/guru-tamu/create');
$cek('form punya materi_pembahasan & dokumentasi',
    str_contains($h, 'name="materi_pembahasan"') && str_contains($h, 'name="dokumentasi"'));

(new GuruTamuController())->store(req([
    'nama_guru_tamu' => 'AUDIT TAMU', 'tahun' => 2026, 'kebutuhan_guru_tamu' => 'TKJ',
    'jumlah_guru_tamu' => 1, 'jumlah_capaian_pembelajaran' => 2, 'jumlah_jam_pelajaran' => 6,
    'materi_pembahasan' => 'Materi audit',
], ['dokumentasi' => pdf('audit-dok.pdf')]));
$t = DB::table('guru_tamu')->where('npsn', '30403017')->where('nama_guru_tamu', 'AUDIT TAMU')->first();
$cek('simpan tamu + materi + dokumentasi', $t && $t->materi_pembahasan && $t->dokumentasi, $t->materi_pembahasan ?? '-');
$h = halaman($kernel, '/guru-tamu');
$cek('daftar tamu punya kolom materi & dokumentasi',
    str_contains($h, 'Materi pembahasan') && str_contains($h, 'Dokumentasi'));

echo "\n=== 4. DOKUMEN MoU ===\n";
$mou = DB::table('mou_kerjasama')->where('npsn', '30403017')->first();
$h = halaman($kernel, '/mou-kerjasama/' . $mou->id);
$cek('detail MoU punya seksi unggah dokumen',
    str_contains($h, 'Dokumen MoU') && str_contains($h, '/dokumen'));
$h = halaman($kernel, '/mou-kerjasama');
$cek('daftar MoU punya kolom Dokumen', str_contains($h, 'Dokumen'));

echo "\n=== 6. PESERTA DIDIK AKTIF: pisah JK & kelas ===\n";
$h = halaman($kernel, '/peserta-aktif');
$cek('tab jenis kelamin & tingkat kelas ada',
    str_contains($h, 'Jenis kelamin') && str_contains($h, 'Tingkat kelas') && substr_count($h, 'class="tab') >= 6);
preg_match_all('/class="tab[^"]*"[^>]*>\s*([^<]+)<span class="tab-count">([\d\.]+)/', $h, $mm);
$tabText = implode(' | ', array_map(fn ($a, $b) => trim($a) . ' ' . $b, $mm[1] ?? [], $mm[2] ?? []));
$cek('tab menampilkan angka', $tabText !== '', $tabText);

foreach (['?jk=L' => 'L', '?jk=P' => 'P'] as $q => $harap) {
    $hh = halaman($kernel, '/peserta-aktif' . $q);
    preg_match_all('/<td class="tight">([LP])<\/td>/', $hh, $jk);
    $unik = array_values(array_unique($jk[1] ?? []));
    $cek('filter ' . $harap . ' hanya tampilkan ' . $harap, $unik === [$harap], 'ditemukan: ' . implode('', $unik));
}

echo "\n=== 5. KOLOM KUNING DATA INDUSTRI ===\n";
$h = halaman($kernel, '/data-industri');
$kolom = ['Nama industri', 'Bidang usaha', 'Alamat', 'No telpon', 'Email', 'Website', 'Lintang', 'Bujur'];
$ada = array_filter($kolom, fn ($k) => str_contains($h, '>' . $k . '<'));
$cek('8 kolom kuning tampil di tabel', count($ada) === 8, count($ada) . '/8 kolom');

// bersihkan
if ($m) {
    \App\Support\Berkas::hapus($m->surat_tugas);
    \App\Support\Berkas::hapus($m->sertifikat);
    DB::table('guru_magang_industri')->where('id', $m->id)->delete();
}
if ($t) {
    \App\Support\Berkas::hapus($t->dokumentasi);
    DB::table('guru_tamu')->where('id', $t->id)->delete();
}

echo "\n=== RINGKASAN ===\n";
$ok = count(array_filter($hasil, fn ($r) => $r[1]));
printf("%d/%d pemeriksaan OK\n", $ok, count($hasil));
printf("sisa data uji: magang=%d tamu=%d\n",
    DB::table('guru_magang_industri')->where('npsn', '30403017')->count(),
    DB::table('guru_tamu')->where('npsn', '30403017')->count());