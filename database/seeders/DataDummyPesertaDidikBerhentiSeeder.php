<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataDummyPesertaDidikBerhentiSeeder extends Seeder
{
    public function run(): void
    {
        $npsn = '30400114';

        $namaSiswa = [
            'Agung Saputra', 'Bima Sakti', 'Candra Kusuma', 'Dwi Cahya Putra', 'Erik Kurniawan',
            'Firman Syah', 'Gerry Maulana', 'Hafiz Ramadhan', 'Ilham Pratama', 'Jaya Kusuma',
            'Krisna Dwi Putra', 'Lutfi Hakim', 'Muhammad Ikhsan', 'Nico Prasetyo', 'Oki Setiawan',
            'Pandu Wijaya', 'Qori Syahputra', 'Rendi Kurniawan', 'Sultan Rizky', 'Tomi Hidayat',
            'Ujang Suryana', 'Vikra Maulana', 'Wira Gunawan', 'Yoga Setiawan', 'Zaki Pratama',
            'Aldo Firmansyah', 'Bayu Aji', 'Cahya Ramadhan', 'Deni Kurniawan', 'Eka Prasetyo',
            'Fadli Syahputra', 'Galih Permana', 'Heri Susanto', 'Ivan Maulana', 'Joni Kurniawan',
            'Kevin Pratama', 'Lukman Nugraha', 'Maman Suryaman', 'Nurul Akbar', 'Oman Sulaeman',
            'Panji Gumilang', 'Raka Dwi Cahyo', 'Sandi Kusuma', 'Taufan Hidayat', 'Udin Samsudin',
            'Vigo Prasetyo', 'Wahid Setiawan', 'Yanto Kurniawan', 'Zulfikar', 'Asep Sunarya',
        ];

        $konsentrasi = [
            'Rekayasa Perangkat Lunak', 'Teknik Jaringan Komputer & Telekomunikasi', 'Multimedia Kreatif',
            'Teknik Elektronika Industri', 'Teknik Otomotif', 'Akuntansi & Keuangan Lembaga',
            'Bisnis Digital', 'Tata Boga', 'Tata Kecantikan', 'Teknik Bangunan',
        ];

        $alasanList = [
            'Pindah ke luar daerah mengikuti orang tua',
            'Pindah ke sekolah lain dengan jurusan berbeda',
            'Kendala ekonomi keluarga',
            'Masalah kesehatan yang berkepanjangan',
            'Kurang minat dengan jurusan yang dipilih',
            'Bekerja untuk membantu ekonomi keluarga',
            'Pindah ke pesantren',
            'Masalah keluarga / ortu bercerai',
            'Tidak cocok dengan lingkungan sekolah',
            'Mengikuti program kejar paket',
            'Pindah ke luar negeri',
            'Melanjutkan pendidikan ke SMA umum',
        ];

        $kelas = ['X', 'XI', 'XII'];
        $status = ['Berhenti', 'Keluar', 'Pindah'];

        $rows = [];
        for ($i = 0; $i < 50; $i++) {
            $rows[] = [
                'npsn' => $npsn,
                'nama_peserta' => $namaSiswa[$i],
                'kelas' => $kelas[array_rand($kelas)],
                'konsentrasi_keahlian' => $konsentrasi[array_rand($konsentrasi)],
                'alasan' => $alasanList[array_rand($alasanList)],
                'tahun_ajaran' => rand(2023, 2026),
                'status' => $status[array_rand($status)],
                'created_at' => now()->subDays(rand(0, 365)),
                'updated_at' => now(),
            ];
        }

        DB::table('peserta_didik_berhenti')->insertOrIgnore($rows);

        $this->command->info(count($rows) . ' data dummy peserta didik berhenti berhasil di-seed.');
    }
}
