<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TabelSekolahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['NPSN' => '30400114', 'NAMA_SEKOLAH' => 'SMK Negeri 1 Samarinda', 'STATUS' => 'Negeri', 'KAB_KOTA' => 'Samarinda'],
            ['NPSN' => '30400115', 'NAMA_SEKOLAH' => 'SMK Negeri 2 Samarinda', 'STATUS' => 'Negeri', 'KAB_KOTA' => 'Samarinda'],
            ['NPSN' => '30400116', 'NAMA_SEKOLAH' => 'SMK Negeri 3 Samarinda', 'STATUS' => 'Negeri', 'KAB_KOTA' => 'Samarinda'],
            ['NPSN' => '30400117', 'NAMA_SEKOLAH' => 'SMK Negeri 1 Balikpapan', 'STATUS' => 'Negeri', 'KAB_KOTA' => 'Balikpapan'],
            ['NPSN' => '30400118', 'NAMA_SEKOLAH' => 'SMK Negeri 2 Balikpapan', 'STATUS' => 'Negeri', 'KAB_KOTA' => 'Balikpapan'],
            ['NPSN' => '30400119', 'NAMA_SEKOLAH' => 'SMK Negeri 1 Tenggarong', 'STATUS' => 'Negeri', 'KAB_KOTA' => 'Kutai Kartanegara'],
            ['NPSN' => '30400120', 'NAMA_SEKOLAH' => 'SMK Negeri 1 Bontang', 'STATUS' => 'Negeri', 'KAB_KOTA' => 'Bontang'],
        ];

        DB::table('tabel_sekolah')->insertOrIgnore($data);

        $this->command->info(count($data) . ' data tabel sekolah berhasil di-seed.');
    }
}
