<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RotateWeakPasswords extends Command
{
    protected $signature = 'bkk:rotate-weak-passwords {--apply : Ubah password lemah sekarang dan keluarkan semua sesi}';

    protected $description = 'Ganti password akun sekolah (= NPSN) dan super admin (password123) dengan password acak; daftar password ditulis sekali ke storage/logs';

    public function handle(): int
    {
        $dir = storage_path('logs');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $lines = ['tipe,id,password'];
        $found = 0;
        $rotated = 0;
        $apply = (bool) $this->option('apply');

        foreach (DB::table('akun_sekolah')->get(['id', 'npsn', 'password']) as $row) {
            if (! $row->password || ! Hash::check((string) $row->npsn, $row->password)) {
                continue;
            }
            $found++;
            $password = Str::password(16, symbols: false);
            if ($apply) {
                DB::table('akun_sekolah')->where('id', $row->id)->update([
                    'password' => Hash::make($password),
                    'updated_at' => now(),
                ]);
                $lines[] = "akun_sekolah,{$row->npsn},{$password}";
                $rotated++;
            }
        }

        foreach (DB::table('super_admins')->get(['id', 'email', 'password']) as $row) {
            if (! $row->password || ! Hash::check('password123', $row->password)) {
                continue;
            }
            $found++;
            $password = Str::password(20, symbols: false);
            if ($apply) {
                DB::table('super_admins')->where('id', $row->id)->update([
                    'password' => Hash::make($password),
                    'updated_at' => now(),
                ]);
                $lines[] = "super_admin,{$row->email},{$password}";
                $rotated++;
            }
        }

        if ($found === 0) {
            $this->info('Tidak ada akun dengan password lemah (NPSN / password123).');

            return self::SUCCESS;
        }

        if (! $apply) {
            $this->warn("{$found} akun masih memakai password lemah. Jalankan ulang dengan --apply untuk merotasi.");

            return self::SUCCESS;
        }

        DB::table('sessions')->delete();

        $path = $dir . '/rotasi-password-' . now()->format('Ymd-His') . '.csv';
        file_put_contents($path, implode(PHP_EOL, $lines) . PHP_EOL);
        chmod($path, 0600);

        $this->warn("{$rotated} password dirotasi; semua sesi aktif dikeluarkan. Password baru tersimpan sekali di: {$path}");

        return self::SUCCESS;
    }
}
