<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataDummyGuruMagangSeeder extends Seeder
{
    public function run(): void
    {
        $npsn = '30400114';

        $data = [
            ['nama_guru' => 'Ahmad Fauzi', 'nama_perusahaan' => 'PT Teknologi Nusantara', 'alamat_perusahaan' => 'Jl. Merdeka No. 45, Jakarta Pusat', 'kab_kota_perusahaan' => 'Jakarta Pusat', 'provinsi_perusahaan' => 'DKI Jakarta', 'durasi_magang' => '3 Bulan', 'email_perusahaan' => 'hrd@teknus.co.id', 'no_telepon_perusahaan' => '021-5551234'],
            ['nama_guru' => 'Siti Nurhaliza', 'nama_perusahaan' => 'CV Karya Mandiri', 'alamat_perusahaan' => 'Jl. Ahmad Yani No. 12, Samarinda', 'kab_kota_perusahaan' => 'Samarinda', 'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '6 Bulan', 'email_perusahaan' => 'info@karyamandiri.com', 'no_telepon_perusahaan' => '0541-732456'],
            ['nama_guru' => 'Budi Santoso', 'nama_perusahaan' => 'PT Borneo Energi', 'alamat_perusahaan' => 'Jl. Pahlawan No. 88, Balikpapan', 'kab_kota_perusahaan' => 'Balikpapan', 'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '4 Bulan', 'email_perusahaan' => 'recruitment@borneoenergi.co.id', 'no_telepon_perusahaan' => '0542-820111'],
            ['nama_guru' => 'Dewi Sartika', 'nama_perusahaan' => 'Rumah Sakit Umum Daerah', 'alamat_perusahaan' => 'Jl. Kesehatan No. 7, Tenggarong', 'kab_kota_perusahaan' => 'Kutai Kartanegara', 'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '3 Bulan', 'email_perusahaan' => 'rsud@kukarkab.go.id', 'no_telepon_perusahaan' => null],
            ['nama_guru' => 'Rudi Hartono', 'nama_perusahaan' => 'Hotel Grand Victory', 'alamat_perusahaan' => 'Jl. Sudirman No. 23, Bontang', 'kab_kota_perusahaan' => 'Bontang', 'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '5 Bulan', 'email_perusahaan' => null, 'no_telepon_perusahaan' => '0548-441234'],
            ['nama_guru' => 'Fitri Handayani', 'nama_perusahaan' => 'PT Kaltim Prima Coal', 'alamat_perusahaan' => 'Jl. Raya Sangatta No. 1, Sangatta', 'kab_kota_perusahaan' => 'Kutai Timur', 'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '6 Bulan', 'email_perusahaan' => 'career@kpc.co.id', 'no_telepon_perusahaan' => '0549-521111'],
            ['nama_guru' => 'Agus Prasetyo', 'nama_perusahaan' => 'Bank Kaltimtara', 'alamat_perusahaan' => 'Jl. Diponegoro No. 56, Samarinda', 'kab_kota_perusahaan' => 'Samarinda', 'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '3 Bulan', 'email_perusahaan' => 'hc@bankkaltimtara.co.id', 'no_telepon_perusahaan' => '0541-733888'],
            ['nama_guru' => 'Rina Marlina', 'nama_perusahaan' => 'PT Pupuk Kaltim', 'alamat_perusahaan' => 'Jl. Bontang Raya Km. 5, Bontang', 'kab_kota_perusahaan' => 'Bontang', 'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '4 Bulan', 'email_perusahaan' => null, 'no_telepon_perusahaan' => null],
            ['nama_guru' => 'Hendra Gunawan', 'nama_perusahaan' => 'SMK Negeri 1 Balikpapan', 'alamat_perusahaan' => 'Jl. MT Haryono No. 1, Balikpapan', 'kab_kota_perusahaan' => 'Balikpapan', 'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '2 Bulan', 'email_perusahaan' => 'smkn1bpn@sch.id', 'no_telepon_perusahaan' => '0542-421789'],
            ['nama_guru' => 'Lestari Wulandari', 'nama_perusahaan' => 'PT Indofood Sukses Makmur', 'alamat_perusahaan' => 'Jl. Yos Sudarso No. 33, Samarinda', 'kab_kota_perusahaan' => 'Samarinda', 'provinsi_perusahaan' => 'Kalimantan Timur', 'durasi_magang' => '6 Bulan', 'email_perusahaan' => 'hrga@indofood.co.id', 'no_telepon_perusahaan' => '0541-745555'],
        ];

        $rows = [];
        foreach ($data as $i => $item) {
            $rows[] = [
                'npsn' => $npsn,
                'nama_guru' => $item['nama_guru'],
                'nama_perusahaan' => $item['nama_perusahaan'],
                'alamat_perusahaan' => $item['alamat_perusahaan'],
                'kab_kota_perusahaan' => $item['kab_kota_perusahaan'],
                'provinsi_perusahaan' => $item['provinsi_perusahaan'],
                'durasi_magang' => $item['durasi_magang'],
                'email_perusahaan' => $item['email_perusahaan'],
                'no_telepon_perusahaan' => $item['no_telepon_perusahaan'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('guru_magang_industri')->insertOrIgnore($rows);

        $this->command->info(count($rows) . ' data dummy guru magang berhasil di-seed.');
    }
}
