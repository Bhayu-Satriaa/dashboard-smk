<?php
/** Uji integrasi spatie/laravel-permission: role, permission, guard, Gate super admin. */
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AkunSekolah;
use App\Models\SuperAdmin;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

$gagal = 0;
$ok = function (string $label, bool $cond) use (&$gagal) {
    echo ($cond ? 'OK   ' : 'GAGAL') . " {$label}\n";
    if (! $cond) $gagal++;
};

$operator = AkunSekolah::where('npsn', '30403017')->firstOrFail();
$sa = SuperAdmin::firstOrFail();

$ok('role operator_sekolah ada (guard web)', Role::where('name', 'operator_sekolah')->where('guard_name', 'web')->exists());
$ok('role super_admin ada (guard super_admin)', Role::where('name', 'super_admin')->where('guard_name', 'super_admin')->exists());
$ok('permission akses-operator ada', Permission::where('name', 'akses-operator')->where('guard_name', 'web')->exists());
$ok('operator punya role operator_sekolah', $operator->hasRole('operator_sekolah'));
$ok('operator punya permission akses-operator', $operator->hasPermissionTo('akses-operator'));
$ok('operator punya permission kelola-upload', $operator->hasPermissionTo('kelola-upload'));
$ok('operator tidak punya role super_admin', ! $operator->hasRole('super_admin'));
$ok('super admin punya role super_admin', $sa->hasRole('super_admin'));
$ok('super admin lolos Gate::allows (Gate::before)', Gate::forUser($sa)->allows('apa-saja'));
$ok('operator tidak lolos Gate::allows(apa-saja)', ! Gate::forUser($operator)->allows('apa-saja'));

echo $gagal === 0 ? "SEMUA OK\n" : "GAGAL: {$gagal}\n";
exit($gagal === 0 ? 0 : 1);
