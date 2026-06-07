<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataDummyPesertaPklSeeder extends Seeder
{
    public function run(): void
    {
        $npsn = '30400114';
        $tahun = [2023, 2024, 2025, 2026];

        $data = [
            // Selesai — tahun 2023
            ['nama_peserta' => 'Ahmad Rizki Fauzi', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Teknik Komputer dan Jaringan', 'nama_industri' => 'PT Telkom Indonesia', 'tanggal_mulai' => '2023-01-15', 'tanggal_selesai' => '2023-04-15', 'tahun_pelajaran' => 2023, 'status' => 'Selesai'],
            ['nama_peserta' => 'Siti Nur Aisyah', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Akuntansi dan Keuangan Lembaga', 'nama_industri' => 'Bank Kaltimtara', 'tanggal_mulai' => '2023-02-01', 'tanggal_selesai' => '2023-05-01', 'tahun_pelajaran' => 2023, 'status' => 'Selesai'],
            ['nama_peserta' => 'Budi Hartono', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Otomatisasi dan Tata Kelola Perkantoran', 'nama_industri' => 'Kantor Walikota Samarinda', 'tanggal_mulai' => '2023-03-10', 'tanggal_selesai' => '2023-06-10', 'tahun_pelajaran' => 2023, 'status' => 'Selesai'],
            ['nama_peserta' => 'Dewi Lestari', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Bisnis Daring dan Pemasaran', 'nama_industri' => 'PT Shopee Indonesia', 'tanggal_mulai' => '2023-07-01', 'tanggal_selesai' => '2023-10-01', 'tahun_pelajaran' => 2023, 'status' => 'Selesai'],
            // Sedang Berjalan — tahun 2024
            ['nama_peserta' => 'Rudi Hermawan', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Teknik Kendaraan Ringan', 'nama_industri' => 'Bengkel Astra Daihatsu', 'tanggal_mulai' => '2024-02-01', 'tanggal_selesai' => '2024-05-01', 'tahun_pelajaran' => 2024, 'status' => 'Selesai'],
            ['nama_peserta' => 'Fitri Handayani', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Tata Boga', 'nama_industri' => 'Hotel Grand Victory', 'tanggal_mulai' => '2024-08-01', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2024, 'status' => 'Sedang Berjalan'],
            ['nama_peserta' => 'Agus Prasetyo', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Multimedia', 'nama_industri' => 'CV Kreatif Media', 'tanggal_mulai' => '2024-09-15', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2024, 'status' => 'Sedang Berjalan'],
            ['nama_peserta' => 'Rina Marlina', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Perhotelan', 'nama_industri' => 'Hotel Bumi Senyiur', 'tanggal_mulai' => '2024-01-10', 'tanggal_selesai' => '2024-04-10', 'tahun_pelajaran' => 2024, 'status' => 'Selesai'],
            // Belum Mulai — tahun 2025
            ['nama_peserta' => 'Hendra Gunawan', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Teknik Komputer dan Jaringan', 'nama_industri' => 'PT Solusi Teknologi', 'tanggal_mulai' => '2025-07-01', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2025, 'status' => 'Belum Mulai'],
            ['nama_peserta' => 'Lestari Wulandari', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Akuntansi dan Keuangan Lembaga', 'nama_industri' => 'Kantor Akuntan Publik', 'tanggal_mulai' => '2025-07-15', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2025, 'status' => 'Belum Mulai'],
            ['nama_peserta' => 'Doni Saputra', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Otomatisasi dan Tata Kelola Perkantoran', 'nama_industri' => 'PT Pupuk Kaltim', 'tanggal_mulai' => '2025-01-20', 'tanggal_selesai' => '2025-04-20', 'tahun_pelajaran' => 2025, 'status' => 'Selesai'],
            ['nama_peserta' => 'Mega Ayu', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Bisnis Daring dan Pemasaran', 'nama_industri' => 'Marketplace Tokopedia', 'tanggal_mulai' => '2025-08-01', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2025, 'status' => 'Sedang Berjalan'],
            // Campuran — tahun 2026
            ['nama_peserta' => 'Irfan Maulana', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Teknik Kendaraan Ringan', 'nama_industri' => 'PT Toyota Astra Motor', 'tanggal_mulai' => '2026-01-05', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2026, 'status' => 'Sedang Berjalan'],
            ['nama_peserta' => 'Puji Lestari', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Tata Boga', 'nama_industri' => 'Restoran Kaltim Raya', 'tanggal_mulai' => '2026-02-01', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2026, 'status' => 'Sedang Berjalan'],
            ['nama_peserta' => 'Yoga Pratama', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Multimedia', 'nama_industri' => 'Studio Film Borneo', 'tanggal_mulai' => '2026-06-01', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2026, 'status' => 'Belum Mulai'],
            ['nama_peserta' => 'Sari Dewanti', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Perhotelan', 'nama_industri' => 'Hotel Mesra Internasional', 'tanggal_mulai' => '2026-06-15', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2026, 'status' => 'Belum Mulai'],
        ];

        $rows = [];
        foreach ($data as $item) {
            $rows[] = [
                'npsn' => $npsn,
                'nama_peserta' => $item['nama_peserta'],
                'kelas' => $item['kelas'],
                'konsentrasi_keahlian' => $item['konsentrasi_keahlian'],
                'nama_industri' => $item['nama_industri'],
                'tanggal_mulai' => $item['tanggal_mulai'],
                'tanggal_selesai' => $item['tanggal_selesai'],
                'tahun_pelajaran' => $item['tahun_pelajaran'],
                'status' => $item['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('peserta_didik_pkl')->insertOrIgnore($rows);

        $this->command->info(count($rows) . ' data dummy peserta didik PKL berhasil di-seed.');
    }
}
