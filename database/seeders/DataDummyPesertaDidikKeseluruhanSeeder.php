<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataDummyPesertaDidikKeseluruhanSeeder extends Seeder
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
                    'jumlah_kelas_x' => rand(120, 400),
                    'jumlah_kelas_xi' => rand(100, 380),
                    'jumlah_kelas_xii' => rand(90, 350),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($records) >= 800) {
                    break 2;
                }
            }
        }

        DB::table('peserta_didik_keseluruhan')->insertOrIgnore($records);

        $inserted = count($records);
        $this->command->info("{$inserted} data dummy keseluruhan peserta didik berhasil di-seed.");
    }
}
