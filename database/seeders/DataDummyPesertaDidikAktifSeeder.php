<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataDummyPesertaDidikAktifSeeder extends Seeder
{
    public function run(): void
    {
        $existingNpsn = DB::table('tabel_sekolah')->pluck('NPSN')->toArray();

        $sekolahBaru = [];
        $npsnStart = 30400121;
        for ($i = 0; $i < 100; $i++) {
            $npsn = (string) ($npsnStart + $i);
            if (in_array($npsn, $existingNpsn)) {
                continue;
            }
            $kabKota = $this->randomKabKota();
            $sekolahBaru[] = [
                'NPSN' => $npsn,
                'NAMA_SEKOLAH' => 'SMK ' . $this->randomNamaSekolah() . ' ' . $kabKota,
                'STATUS' => $i % 5 === 0 ? 'Swasta' : 'Negeri',
                'KAB_KOTA' => $kabKota,
            ];
        }

        DB::table('tabel_sekolah')->insertOrIgnore($sekolahBaru);
        $this->command->info(count($sekolahBaru) . ' sekolah tambahan berhasil di-seed.');

        $allNpsn = DB::table('tabel_sekolah')->pluck('NPSN')->toArray();

        $konsentrasi = [
            'Teknik Komputer & Jaringan', 'Rekayasa Perangkat Lunak', 'Multimedia',
            'Akuntansi', 'Administrasi Perkantoran', 'Pemasaran',
            'Tata Boga', 'Tata Busana', 'Teknik Kendaraan Ringan', 'Teknik Sepeda Motor',
        ];

        $namaDepan = ['Ahmad', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Gilang', 'Hana', 'Indra', 'Joko',
            'Kartika', 'Lestari', 'Muhammad', 'Nina', 'Omar', 'Putri', 'Rizky', 'Sari', 'Tono', 'Ulya'];
        $namaBelakang = ['Pratama', 'Wijaya', 'Sari', 'Putra', 'Utami', 'Setiawan', 'Lestari', 'Kurniawan',
            'Rahayu', 'Saputra', 'Anggraini', 'Permana', 'Handayani', 'Nugroho', 'Wulandari'];

        $records = [];
        $now = now();

        foreach ($allNpsn as $npsn) {
            $namaSiswa = $namaDepan[array_rand($namaDepan)] . ' ' . $namaBelakang[array_rand($namaBelakang)];
            $nisn = str_pad(mt_rand(1000000000, 9999999999), 10, '0', STR_PAD_LEFT);
            $kelas = ['X', 'XI', 'XII'][array_rand(['X', 'XI', 'XII'])];
            $konst = $konsentrasi[array_rand($konsentrasi)];
            $rombel = $kelas . ' ' . $konst . ' ' . mt_rand(1, 5);

            $records[] = [
                'npsn' => $npsn,
                'nisn' => $nisn,
                'nama' => $namaSiswa,
                'konsentrasi_keahlian' => $konst,
                'kelas' => $kelas,
                'rombel' => $rombel,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('peserta_didik_aktif')->insertOrIgnore($records);

        $inserted = count($records);
        $this->command->info("{$inserted} data dummy peserta didik aktif berhasil di-seed.");
    }

    private function randomKabKota(): string
    {
        $list = [
            'Samarinda', 'Balikpapan', 'Bontang', 'Kutai Kartanegara',
            'Kutai Timur', 'Kutai Barat', 'Penajam Paser Utara', 'Paser',
            'Berau', 'Mahakam Ulu',
        ];
        return $list[array_rand($list)];
    }

    private function randomNamaSekolah(): string
    {
        $prefix = [
            'Negeri 1', 'Negeri 2', 'Negeri 3', 'Negeri 4', 'Negeri 5',
            'Negeri 6', 'Negeri 7', 'Negeri 8', 'Negeri 9', 'Negeri 10',
            'Negeri 11', 'Negeri 12', 'Negeri 13', 'Negeri 14', 'Negeri 15',
            'Plus', 'Unggulan', 'Pembangunan', 'Terpadu', 'IT',
            'Cendekia', 'Mandiri', 'Binaan', 'Teladan', 'Percontohan',
        ];
        $suffix = [
            'Bina Bangsa', 'Karya Mandiri', 'Prestasi Gemilang', 'Harapan Bangsa',
            'Nusantara', 'Bhakti Pertiwi', 'Panca Budi', 'Tunas Bangsa',
            'Ganesha', 'Diponegoro', 'Kartini', 'Muhammadiyah',
            'Kebangsaan', 'Pembangunan', 'Cipta Karya', 'Budi Luhur',
        ];
        return $prefix[array_rand($prefix)] . ' ' . $suffix[array_rand($suffix)];
    }
}
