<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@bkk-kaltim.go.id';
        $password = Str::password(20, symbols: false);

        $inserted = DB::table('super_admins')->insertOrIgnore([
            'name' => 'Super Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (! $inserted) {
            $this->command?->info('Super admin sudah ada; password tidak diubah.');

            return;
        }

        $dir = storage_path('logs');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $path = $dir . '/seed-password-superadmin-' . now()->format('Ymd-His') . '.txt';
        file_put_contents($path, "email,password\n{$email},{$password}\n");
        chmod($path, 0600);

        $this->command?->warn("Super admin dibuat. Login: {$email} / {$password} — tersimpan sekali di: {$path}");
    }
}
