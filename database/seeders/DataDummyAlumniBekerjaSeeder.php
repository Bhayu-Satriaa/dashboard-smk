<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataDummyAlumniBekerjaSeeder extends Seeder
{
    public function run(): void
    {
        $allNpsn = DB::table('tabel_sekolah')->pluck('NPSN')->toArray();

        $nama = [
            'Ahmad Rizki', 'Siti Nurhaliza', 'Budi Santoso', 'Dewi Sartika', 'Rudi Hartono',
            'Fitri Handayani', 'Agus Prasetyo', 'Rina Marlina', 'Hendra Gunawan', 'Lestari Wulandari',
            'Doni Saputra', 'Mega Ayu', 'Irfan Maulana', 'Puji Lestari', 'Yoga Pratama',
            'Sari Dewanti', 'Adi Nugroho', 'Bella Safira', 'Candra Wijaya', 'Dian Permata',
            'Eko Prasetyo', 'Fani Rahmawati', 'Gilang Ramadhan', 'Hana Fitria', 'Indra Kusuma',
            'Joko Susilo', 'Kiki Amalia', 'Luki Pratama', 'Mira Wati', 'Nanda Putra',
            'Oki Setiawan', 'Putri Ayu', 'Qori Hidayat', 'Rizky Febrian', 'Siska Dewi',
            'Teguh Santoso', 'Umi Kalsum', 'Vino Ardiansyah', 'Winda Lestari', 'Yusuf Hidayat',
            'Zaki Maulana', 'Ani Rahmawati', 'Bayu Aditya', 'Cici Paramita', 'Deni Setiawan',
            'Eva Marlina', 'Fajar Utama', 'Gita Puspita', 'Heru Prasetyo', 'Intan Permatasari',
            'Akbar Maulana', 'Bunga Citra', 'Citra Kirana', 'Dwiki Dharmawan', 'Elok Faiqoh',
            'Fahmi Alamsyah', 'Gita Savitri', 'Hafidz Firmansyah', 'Indah Permata Sari', 'Jihan Talita',
            'Karina Ayu', 'Lutfhi Nurhadi', 'Miftahul Jannah', 'Nadia Kusuma', 'Olivia Pramesti',
            'Panji Saputro', 'Qonita Zahra', 'Rahmat Hidayat', 'Salsabila Rahma', 'Titis Anggraeni',
        ];

        $perusahaan = [
            'PT Teknologi Nusantara', 'CV Karya Mandiri', 'PT Borneo Energi', 'Bank Kaltimtara',
            'PT Pupuk Kaltim', 'Hotel Grand Victory', 'PT Kaltim Prima Coal', 'RS Umum Daerah',
            'PT Indofood Sukses Makmur', 'PT Telkom Indonesia', 'Shopee Indonesia', 'Tokopedia',
            'PT Pertamina', 'PT Semen Indonesia', 'PT PLN', 'Gojek Indonesia',
            'PT Astra Honda Motor', 'PT Toyota Astra Motor', 'PT Samsung Electronics', 'Telkomsel',
        ];

        $posisi = [
            'Software Engineer', 'Marketing', 'Teknisi', 'Staff Akuntan', 'HRD',
            'Admin', 'Sales', 'Analyst', 'Supervisor', 'Manager',
            'Desainer', 'Guru', 'Wirausaha', 'Karyawan', 'Operator',
        ];

        $universitas = [
            'Universitas Mulawarman', 'Universitas Hasanuddin', 'Universitas Gadjah Mada',
            'Institut Teknologi Bandung', 'Universitas Indonesia', 'Universitas Brawijaya',
            'Universitas Diponegoro', 'Institut Teknologi Sepuluh Nopember', 'Universitas Airlangga',
            'Universitas Padjadjaran', 'Universitas Negeri Makassar', 'Universitas Negeri Jakarta',
            'Politeknik Negeri Samarinda', 'Universitas Widya Gama', 'Universitas Balikpapan',
            'Universitas Terbuka', 'STMIK Widya Cipta Dharma', 'Politeknik Pertanian Samarinda',
        ];

        $jurusanList = [
            'Teknik Informatika', 'Sistem Informasi', 'Manajemen', 'Akuntansi',
            'Teknik Mesin', 'Teknik Elektro', 'Teknik Sipil', 'Arsitektur',
            'Kedokteran', 'Keperawatan', 'Farmasi', 'Hukum',
            'Ilmu Komunikasi', 'Psikologi', 'Ekonomi Pembangunan', 'Agribisnis',
            'Pendidikan Matematika', 'Pendidikan Bahasa Inggris', 'Teknik Kimia', 'Desain Komunikasi Visual',
        ];

        $records = [];
        $now = now();
        $used = [];

        foreach ($allNpsn as $npsn) {
            $countPerSekolah = rand(30, 60);
            for ($i = 0; $i < $countPerSekolah; $i++) {
                $namaAlumni = $nama[array_rand($nama)];
                $tahunLulus = (string) rand(2018, 2025);
                $key = $npsn . '|' . $namaAlumni . '|' . $tahunLulus;

                if (isset($used[$key])) continue;
                $used[$key] = true;

                $status = ['bekerja', 'bekerja', 'bekerja', 'bekerja', 'kuliah', 'wirausaha'][array_rand([0,1,2,3,4,5])];
                $masaTunggu = $status === 'bekerja' ? rand(1, 12) : null;
                $sesuai = $status === 'bekerja' ? (rand(0, 1) ? '1' : '0') : '0';
                $umr = $status === 'bekerja' ? (rand(0, 1) ? '1' : '0') : '0';
                $namaPerusahaan = $status === 'bekerja' ? $perusahaan[array_rand($perusahaan)] : '-';
                $posisiVal = $status === 'bekerja' ? $posisi[array_rand($posisi)] : null;

                $namaPt = $status === 'kuliah' ? $universitas[array_rand($universitas)] : null;
                $jurusanVal = $status === 'kuliah' ? $jurusanList[array_rand($jurusanList)] : null;

                $records[] = [
                    'npsn' => $npsn,
                    'nama_alumni' => $namaAlumni,
                    'tahun_lulus' => $tahunLulus,
                    'nama_perusahaan' => $namaPerusahaan,
                    'posisi' => $posisiVal,
                    'status' => $status,
                    'masa_tunggu_bulan' => $masaTunggu,
                    'sesuai_keahlian' => $sesuai,
                    'penghasilan_diatas_umr' => $umr,
                    'nama_pt' => $namaPt,
                    'jurusan' => $jurusanVal,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($records) >= 5000) {
                    break 2;
                }
            }
        }

        DB::table('alumni_bekerja')->insertOrIgnore($records);

        $inserted = count($records);
        $this->command->info("{$inserted} data dummy alumni bekerja berhasil di-seed.");
    }
}
