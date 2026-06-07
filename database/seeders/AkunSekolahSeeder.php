<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AkunSekolahSeeder extends Seeder
{
    public function run(): void
    {
        $npsnList = DB::table('tabel_sekolah')->pluck('NPSN');

        $data = $npsnList->map(fn($npsn) => [
            'npsn' => $npsn,
            'password' => Hash::make($npsn),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();

        DB::table('akun_sekolah')->insertOrIgnore($data);

        $this->command->info(count($data) . ' akun sekolah berhasil di-seed.');
    }
}
