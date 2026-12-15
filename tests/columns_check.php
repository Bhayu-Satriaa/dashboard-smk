<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (['tabel_sekolah', 'alumni_bekerja', 'dapodik_ptk', 'peserta_didik_aktif', 'peserta_didik_pkl', 'data_industri', 'mou_kerjasama'] as $t) {
    echo "== {$t}\n" . implode(', ', Illuminate\Support\Facades\Schema::getColumnListing($t)) . "\n\n";
}
