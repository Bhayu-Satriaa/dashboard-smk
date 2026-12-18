<?php
require '/var/www/bkk/vendor/autoload.php';
$app = require '/var/www/bkk/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$n = DB::table('dapodik_ptk')->where('npsn', '30403017')->where('is_dummy', 1)->delete();
echo "SMK7 dummy PTK dihapus: {$n}\n";
echo "SMK7 PTK sekarang: " . DB::table('dapodik_ptk')->where('npsn', '30403017')->count() . "\n";
echo "Total PTK: " . DB::table('dapodik_ptk')->count() . "\n";
