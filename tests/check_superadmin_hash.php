<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=' . __DIR__ . '/../database/demo.sqlite');
config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => __DIR__ . '/../database/demo.sqlite']);

$row = Illuminate\Support\Facades\DB::table('super_admins')->first();
foreach (['password123', 'password', 'admin123', 'superadmin'] as $pw) {
    printf("%-14s %s\n", $pw, Illuminate\Support\Facades\Hash::check($pw, $row->password) ? 'COCOK' : 'tidak');
}
echo "email: {$row->email} | active: {$row->is_active}\n";
