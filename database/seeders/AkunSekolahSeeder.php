<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AkunSekolahSeeder extends Seeder
{
    public function run(): void
    {
        $npsnList = DB::table('tabel_sekolah')->pluck('NPSN');
        $lines = ['npsn,password'];
        $created = 0;

        foreach ($npsnList as $npsn) {
            $password = Str::password(16, symbols: false);

            $inserted = DB::table('akun_sekolah')->insertOrIgnore([
                'npsn' => $npsn,
                'password' => Hash::make($password),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($inserted) {
                $lines[] = $npsn . ',' . $password;
                $created++;
            }
        }

        if ($created > 0) {
            $path = $this->simpanPassword($lines);
            $this->command?->warn("{$created} akun sekolah dibuat. Password acak tersimpan di: {$path}");
        }

        $this->command?->info("{$created} akun sekolah baru di-seed; akun yang sudah ada tidak diubah.");
    }

    private function simpanPassword(array $lines): string
    {
        $dir = storage_path('logs');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $path = $dir . '/seed-password-sekolah-' . now()->format('Ymd-His') . '.csv';
        file_put_contents($path, implode(PHP_EOL, $lines) . PHP_EOL);
        chmod($path, 0600);

        return $path;
    }
}
