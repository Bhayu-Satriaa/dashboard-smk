<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataDummyPesertaDidikMengulangSeeder extends Seeder
{
    public function run(): void
    {
        $npsn = '30400114';

        $namaSiswa = [
            'Ahmad Rizky Pratama', 'Muhammad Fadhil Ramadhan', 'Bagas Setiawan', 'Dimas Anggara Putra', 'Eko Prasetyo Nugroho',
            'Fajar Sidik Permana', 'Gilang Ramadhan', 'Hendra Kusuma Wardana', 'Irfan Maulana', 'Joko Susilo',
            'Kurniawan Adi Saputra', 'Lintang Putra Pratama', 'Muhammad Rizaldi', 'Nanda Febriansyah', 'Omar Faruk',
            'Putra Aji Wibowo', 'Rahmat Hidayat', 'Sandi Kurniawan', 'Taufik Hidayatullah', 'Umar Bakri',
            'Vino Gading Saputra', 'Wahyu Nugroho', 'Yusuf Arief Rahman', 'Zainal Arifin', 'Aditya Prayoga',
            'Budi Hartono', 'Cahyo Nugroho', 'Dedi Supriyanto', 'Elang Pratama', 'Fikri Ahmad',
            'Gilang Saputra', 'Hadi Firmansyah', 'Indra Kusuma', 'Jefri Cahyadi', 'Kukuh Prasetyo',
            'Lukman Hakim', 'Mega Bintang', 'Novan Firmansyah', 'Oscar Pratama', 'Panca Wijaya',
            'Rian Hidayat', 'Surya Darma', 'Teguh Santoso', 'Ucok Siregar', 'Vicky Prasetyo',
            'Wawan Setiawan', 'Yoga Pratama', 'Zulkifli', 'Aldi Kurniawan', 'Bayu Segara',
        ];

        $konsentrasi = [
            'Rekayasa Perangkat Lunak', 'Teknik Jaringan Komputer & Telekomunikasi', 'Multimedia Kreatif',
            'Teknik Elektronika Industri', 'Teknik Otomotif', 'Akuntansi & Keuangan Lembaga',
            'Bisnis Digital', 'Tata Boga', 'Tata Kecantikan', 'Teknik Bangunan',
        ];

        $alasanList = [
            'Tidak memenuhi nilai minimum pada mata pelajaran produktif',
            'Kurang hadir / absensi tidak memenuhi syarat',
            'Nilai ujian praktik di bawah standar ketuntasan',
            'Tidak menyelesaikan tugas akhir / projek',
            'Pindah dari sekolah lain dan perlu penyesuaian kurikulum',
            'Mengulang mata pelajaran matematika',
            'Mengulang mata pelajaran bahasa inggris',
            'Nilai rapor semester ganjil di bawah KKM',
            'Tidak lulus ujian sekolah',
            'Konsentrasi keahlian belum tuntas',
        ];

        $kelas = ['X', 'XI', 'XII'];
        $status = ['Mengulang', 'Lulus'];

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

        DB::table('peserta_didik_mengulang')->insertOrIgnore($rows);

        $this->command->info(count($rows) . ' data dummy peserta didik mengulang berhasil di-seed.');
    }
}
