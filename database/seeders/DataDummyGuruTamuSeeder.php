<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataDummyGuruTamuSeeder extends Seeder
{
    public function run(): void
    {
        $npsn = '30400114';

        $namaGuru = [
            'Dr. Ir. Hadi Pranoto, M.T.',
            'Dra. Sri Mulyani, M.Pd.',
            'Ir. Bambang Sutrisno, M.M.',
            'Prof. Dr. Retno Widiastuti, M.Si.',
            'Ahmad Rizal, S.Kom., M.T.',
            'Dra. Nurhayati, M.Pd.',
            'Ir. Eko Priyanto, M.Eng.',
            'Dr. Fitria Anggraini, S.Pd., M.Pd.',
            'Mohammad Syafi\'i, S.T., M.T.',
            'Dr. Ratna Sari, M.Pd.',
            'Ir. Wahyu Hidayat, M.M.',
            'Siti Aminah, S.Pd., M.Pd.',
            'Dr. Ir. Agus Setiawan, M.T.',
            'Dra. Endang Lestari, M.Si.',
            'Ir. Dedi Kurniawan, M.Eng.',
            'Dr. Lina Marlina, S.Pd., M.Pd.',
            'H. Abdul Rohman, S.T., M.T.',
            'Dra. Wiwin Winarni, M.Pd.',
            'Ir. Tri Handoko, M.M.',
            'Dr. Novi Susanti, M.Si.',
            'Ir. Rudi Hartono, M.T.',
            'Dra. Yuliana, M.Pd.',
            'Dr. Ir. Surya Darma, M.Eng.',
            'Hj. Nurul Hidayah, S.Pd., M.Pd.',
            'Ir. Budi Santoso, M.M.',
            'Dr. Wati Susilawati, M.Pd.',
            'Ir. Heri Purnomo, M.T.',
            'Dra. Minarni, M.Si.',
            'Dr. Agung Prabowo, S.T., M.T.',
            'Ir. Dewi Kartika, M.Eng.',
            'Dra. Sulasmi, M.Pd.',
            'Dr. Ir. Hendra Gunawan, M.M.',
            'Rina Febrianti, S.Pd., M.Pd.',
            'Ir. Joko Widodo, M.T.',
            'Dr. Dwi Rahayu, M.Si.',
            'Ir. Arifin, M.Eng.',
            'Dra. Tuti Alawiyah, M.Pd.',
            'Dr. Susanto, S.T., M.T.',
            'Ir. Mega Wati, M.M.',
            'Dra. Rahmawati, M.Pd.',
            'Dr. Ir. Firmansyah, M.T.',
            'Hj. Aisyah, S.Pd., M.Pd.',
            'Ir. Ridwan Kamil, M.Eng.',
            'Dr. Putri Lestari, M.Si.',
            'Ir. Yudi Cahyono, M.T.',
            'Dra. Nurjanah, M.Pd.',
            'Dr. Bayu Aji, S.T., M.T.',
            'Ir. Kartika Sari, M.M.',
            'Dra. Mahmudah, M.Pd.',
            'Dr. Ir. Sigit Prasetyo, M.Eng.',
        ];

        $kebutuhanList = [
            'Keahlian Rekayasa Perangkat Lunak',
            'Keahlian Teknik Jaringan Komputer & Telekomunikasi',
            'Keahlian Multimedia Kreatif',
            'Keahlian Teknik Elektronika Industri',
            'Keahlian Teknik Otomotif',
            'Keahlian Akuntansi & Keuangan Lembaga',
            'Keahlian Bisnis Digital',
            'Keahlian Tata Boga',
            'Keahlian Tata Kecantikan',
            'Keahlian Teknik Bangunan',
            'Keahlian Agribisnis Tanaman Pangan & Hortikultura',
            'Keahlian Teknik Pendingin & Tata Udara',
            'Keahlian Desain Komunikasi Visual',
            'Keahlian Teknik Sepeda Motor',
            'Keahlian Teknik Kendaraan Ringan',
        ];

        $rows = [];
        for ($i = 0; $i < 50; $i++) {
            $tahun = rand(2022, 2026);
            $rows[] = [
                'npsn' => $npsn,
                'nama_guru_tamu' => $namaGuru[$i],
                'tahun' => $tahun,
                'kebutuhan_guru_tamu' => $kebutuhanList[array_rand($kebutuhanList)],
                'jumlah_guru_tamu' => rand(1, 5),
                'jumlah_capaian_pembelajaran' => rand(2, 12),
                'jumlah_jam_pelajaran' => rand(4, 40),
                'created_at' => now()->subDays(rand(0, 365)),
                'updated_at' => now(),
            ];
        }

        DB::table('guru_tamu')->insertOrIgnore($rows);

        $this->command->info(count($rows) . ' data dummy guru tamu berhasil di-seed.');
    }
}
