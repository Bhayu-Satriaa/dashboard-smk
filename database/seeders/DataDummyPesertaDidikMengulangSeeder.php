<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataDummyPesertaDidikMengulangSeeder extends Seeder
{
    public function run(): void
    {
        $allNpsn = DB::table('tabel_sekolah')->pluck('NPSN')->toArray();

        $tahunAjaran = [];
        for ($y = 2018; $y <= 2025; $y++) {
            $tahunAjaran[] = $y . '/' . ($y + 1);
        }

        $records = [];
        $now = now();

        foreach ($allNpsn as $npsn) {
            foreach ($tahunAjaran as $ta) {
                $records[] = [
                    'npsn' => $npsn,
                    'tahun_ajaran' => $ta,
                    'jumlah_kelas_x' => rand(2, 20),
                    'jumlah_kelas_xi' => rand(1, 15),
                    'jumlah_kelas_xii' => rand(1, 10),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($records) >= 800) {
                    break 2;
                }
            }
        }

        DB::table('peserta_didik_mengulang')->insertOrIgnore($records);

        $inserted = count($records);
        $this->command->info("{$inserted} data dummy peserta didik mengulang berhasil di-seed.");
    }
}
