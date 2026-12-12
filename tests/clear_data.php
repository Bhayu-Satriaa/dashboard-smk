<?php
// Kosongkan tabel DATA saja. Akun login, master sekolah, dan migrasi tetap.
require __DIR__ . '/../vendor/autoload.php';

$p = new PDO('mysql:host=127.0.0.1;dbname=dashboard_smk_kaltim2', 'root', '');
$p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Tabel data yang diisi lewat impor excel / input manual.
$tabelData = [
    'data_industri',
    'peserta_didik_aktif',
    'peserta_didik_pkl',
    'peserta_didik_mengulang',
    'peserta_didik_berhenti',
    'peserta_didik_mutasi',
    'peserta_didik_keseluruhan',
    'alumni_bekerja',
    'guru_magang_industri',
    'guru_tamu',
    'unit_produksi_tefa',
    'mou_kerjasama',
    'kompetensi_keahlian',
    'dapodik_ptk',
    'dapodik_rombel',
    'dapodik_blockgrant',
    'dapodik_profil',
    'dapodik_statistik',
];

// Tabel yang TIDAK disentuh.
$tabelTetap = ['akun_sekolah', 'tabel_sekolah', 'super_admins', 'migrations'];

$p->exec('SET FOREIGN_KEY_CHECKS=0');

printf("%-28s %s\n", 'TABEL', 'SEBELUM -> SESUDAH');
foreach ($tabelData as $t) {
    $before = (int) $p->query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn();
    $p->exec("TRUNCATE TABLE `{$t}`");
    $after = (int) $p->query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn();
    printf("%-28s %d -> %d%s\n", $t, $before, $after, $after === 0 ? '' : '  !! BELUM KOSONG');
}

$p->exec('SET FOREIGN_KEY_CHECKS=1');

echo PHP_EOL . "Tabel yang dipertahankan:" . PHP_EOL;
foreach ($tabelTetap as $t) {
    printf("  %-20s %d baris\n", $t, (int) $p->query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn());
}

echo PHP_EOL . "Login uji (akun sekolah):" . PHP_EOL;
foreach ($p->query("SELECT npsn, is_active FROM akun_sekolah ORDER BY npsn LIMIT 3") as $r) {
    printf("  npsn=%s aktif=%s\n", $r['npsn'], $r['is_active']);
}
