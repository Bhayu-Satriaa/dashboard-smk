<?php

namespace Database\Seeders;

use App\Models\AkunSekolah;
use App\Models\SuperAdmin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesPermissionsSeeder extends Seeder
{
    /** Permission operator sekolah (guard web). */
    public const PERMISSIONS = [
        'akses-operator',
        'kelola-upload',
        'kelola-riwayat-upload',
        'kelola-peserta-didik',
        'kelola-pkl',
        'kelola-ptk',
        'kelola-industri-mou',
        'kelola-prestasi',
        'kelola-alumni',
        'kelola-penelusuran',
        'kelola-guru-magang-tamu',
    ];

    public function run(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $name) {
            Permission::findOrCreate($name, 'web');
        }

        $operator = Role::findOrCreate('operator_sekolah', 'web');
        $operator->syncPermissions(self::PERMISSIONS);

        // Role super admin di guard terpisah (super_admin); hak akses penuh via Gate::before.
        Role::findOrCreate('super_admin', 'super_admin');

        // Assign ke semua akun yang sudah ada (idempotent).
        AkunSekolah::query()->chunkById(200, function ($akun) {
            foreach ($akun as $u) {
                if (! $u->hasRole('operator_sekolah')) {
                    $u->assignRole('operator_sekolah');
                }
            }
        });

        SuperAdmin::query()->chunkById(200, function ($admins) {
            foreach ($admins as $a) {
                if (! $a->hasRole('super_admin')) {
                    $a->assignRole('super_admin');
                }
            }
        });

        $registrar->forgetCachedPermissions();
    }
}
