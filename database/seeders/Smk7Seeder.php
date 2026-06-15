<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Smk7Seeder extends Seeder
{
    public function run(): void
    {
        $npsn = '30403017';

        DB::table('tabel_sekolah')->insertOrIgnore([
            'NPSN' => $npsn,
            'NAMA_SEKOLAH' => 'SMK Negeri 7 Samarinda',
            'STATUS' => 'Negeri',
            'KAB_KOTA' => 'Samarinda',
        ]);

        DB::table('akun_sekolah')->insertOrIgnore([
            'npsn' => $npsn,
            'password' => Hash::make($npsn),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $now = now();
        $pesertaRecords = [];
        for ($y = 2018; $y <= 2025; $y++) {
            $pesertaRecords[] = [
                'npsn' => $npsn,
                'tahun_ajaran' => $y . '/' . ($y + 1),
                'jumlah_kelas_x' => rand(120, 400),
                'jumlah_kelas_xi' => rand(100, 380),
                'jumlah_kelas_xii' => rand(90, 350),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('peserta_didik_keseluruhan')->insertOrIgnore($pesertaRecords);
        $this->command->info(count($pesertaRecords) . ' data peserta didik keseluruhan berhasil di-seed.');

        $industriData = [
            ['nama_industri' => 'PT Telkom Indonesia', 'alamat_industri' => 'Jl. P. Antasari No.35', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'email_industri' => 'info@telkom.co.id', 'no_telepon_industri' => '0541-761234'],
            ['nama_industri' => 'Bank Kaltimtara', 'alamat_industri' => 'Jl. KH. Wahid Hasyim No.1', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'email_industri' => 'info@bankkaltimtara.co.id', 'no_telepon_industri' => '0541-742222'],
            ['nama_industri' => 'PT Pupuk Kaltim', 'alamat_industri' => 'Jl. James Simandjuntak No.1', 'kab_kota' => 'Bontang', 'provinsi' => 'Kalimantan Timur', 'email_industri' => 'info@pupukkaltim.com', 'no_telepon_industri' => '0548-41111'],
            ['nama_industri' => 'Hotel Grand Victory', 'alamat_industri' => 'Jl. P. Diponegoro No.89', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'email_industri' => 'info@grandvictory.co.id', 'no_telepon_industri' => '0541-735555'],
            ['nama_industri' => 'PT Kaltim Prima Coal', 'alamat_industri' => 'Jl. Soekarno-Hatta Km.3,5', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'email_industri' => 'info@kpc.co.id', 'no_telepon_industri' => '0541-762500'],
            ['nama_industri' => 'PT Eka Mas Republik', 'alamat_industri' => 'Jl. Cendana No.12', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'email_industri' => 'hrd@ekamas.co.id', 'no_telepon_industri' => '0541-741111'],
            ['nama_industri' => 'RS Umum Daerah Abdul Wahab Sjahranie', 'alamat_industri' => 'Jl. Palang Merah No.1', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'email_industri' => 'info@rsaws.co.id', 'no_telepon_industri' => '0541-738000'],
            ['nama_industri' => 'PT Toyota Astra Motor', 'alamat_industri' => 'Jl. Yos Sudarso No.50', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'email_industri' => 'info@toyota.astra.co.id', 'no_telepon_industri' => '0541-736666'],
            ['nama_industri' => 'Hotel Bumi Senyiur', 'alamat_industri' => 'Jl. P. Diponegoro No.23', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'email_industri' => 'info@bumisenyiur.co.id', 'no_telepon_industri' => '0541-734444'],
            ['nama_industri' => 'PT Indofood Sukses Makmur', 'alamat_industri' => 'Jl. Pelabuhan No.8', 'kab_kota' => 'Samarinda', 'provinsi' => 'Kalimantan Timur', 'email_industri' => 'info@indofood.co.id', 'no_telepon_industri' => '0541-732222'],
        ];

        $industriRecords = [];
        foreach ($industriData as $item) {
            $industriRecords[] = array_merge($item, [
                'npsn' => $npsn,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        DB::table('data_industri')->insertOrIgnore($industriRecords);
        $this->command->info(count($industriRecords) . ' data industri berhasil di-seed.');

        $industriMap = DB::table('data_industri')
            ->where('npsn', $npsn)
            ->pluck('id', 'nama_industri');

        $pklData = [
            ['nama_peserta' => 'Ahmad Rizki Fauzi', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Teknik Komputer dan Jaringan', 'nama_industri' => 'PT Telkom Indonesia', 'tanggal_mulai' => '2024-01-15', 'tanggal_selesai' => '2024-04-15', 'tahun_pelajaran' => 2024, 'status' => 'Selesai'],
            ['nama_peserta' => 'Siti Nur Aisyah', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Akuntansi dan Keuangan Lembaga', 'nama_industri' => 'Bank Kaltimtara', 'tanggal_mulai' => '2024-02-01', 'tanggal_selesai' => '2024-05-01', 'tahun_pelajaran' => 2024, 'status' => 'Selesai'],
            ['nama_peserta' => 'Budi Hartono', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Otomatisasi dan Tata Kelola Perkantoran', 'nama_industri' => 'PT Pupuk Kaltim', 'tanggal_mulai' => '2024-03-10', 'tanggal_selesai' => '2024-06-10', 'tahun_pelajaran' => 2024, 'status' => 'Selesai'],
            ['nama_peserta' => 'Dewi Lestari', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Bisnis Daring dan Pemasaran', 'nama_industri' => 'PT Indofood Sukses Makmur', 'tanggal_mulai' => '2024-07-01', 'tanggal_selesai' => '2024-10-01', 'tahun_pelajaran' => 2024, 'status' => 'Selesai'],
            ['nama_peserta' => 'Rudi Hermawan', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Teknik Kendaraan Ringan', 'nama_industri' => 'PT Toyota Astra Motor', 'tanggal_mulai' => '2025-02-01', 'tanggal_selesai' => '2025-05-01', 'tahun_pelajaran' => 2025, 'status' => 'Selesai'],
            ['nama_peserta' => 'Fitri Handayani', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Tata Boga', 'nama_industri' => 'Hotel Grand Victory', 'tanggal_mulai' => '2025-08-01', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2025, 'status' => 'Sedang Berjalan'],
            ['nama_peserta' => 'Agus Prasetyo', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Multimedia', 'nama_industri' => 'PT Kaltim Prima Coal', 'tanggal_mulai' => '2025-09-15', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2025, 'status' => 'Sedang Berjalan'],
            ['nama_peserta' => 'Rina Marlina', 'kelas' => 'XII', 'konsentrasi_keahlian' => 'Perhotelan', 'nama_industri' => 'Hotel Bumi Senyiur', 'tanggal_mulai' => '2025-01-10', 'tanggal_selesai' => '2025-04-10', 'tahun_pelajaran' => 2025, 'status' => 'Selesai'],
            ['nama_peserta' => 'Hendra Gunawan', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Teknik Komputer dan Jaringan', 'nama_industri' => 'PT Eka Mas Republik', 'tanggal_mulai' => '2026-07-01', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2026, 'status' => 'Belum Mulai'],
            ['nama_peserta' => 'Lestari Wulandari', 'kelas' => 'XI', 'konsentrasi_keahlian' => 'Akuntansi dan Keuangan Lembaga', 'nama_industri' => 'RS Umum Daerah Abdul Wahab Sjahranie', 'tanggal_mulai' => '2026-07-15', 'tanggal_selesai' => null, 'tahun_pelajaran' => 2026, 'status' => 'Belum Mulai'],
        ];

        $pklRecords = [];
        foreach ($pklData as $item) {
            $pklRecords[] = [
                'npsn' => $npsn,
                'nama_peserta' => $item['nama_peserta'],
                'kelas' => $item['kelas'],
                'konsentrasi_keahlian' => $item['konsentrasi_keahlian'],
                'data_industri_id' => $industriMap[$item['nama_industri']] ?? null,
                'nama_industri' => $item['nama_industri'],
                'tanggal_mulai' => $item['tanggal_mulai'],
                'tanggal_selesai' => $item['tanggal_selesai'],
                'tahun_pelajaran' => $item['tahun_pelajaran'],
                'status' => $item['status'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('peserta_didik_pkl')->insertOrIgnore($pklRecords);
        $this->command->info(count($pklRecords) . ' data peserta PKL berhasil di-seed.');

        $files = [
            base_path('data_responden_alumni.xlsx'),
            base_path('data_responden_alumni_2022.xlsx'),
        ];

        $totalInserted = 0;

        foreach ($files as $file) {
            if (!file_exists($file)) {
                $this->command->warn("File tidak ditemukan: {$file}");
                continue;
            }

            $spreadsheet = IOFactory::load($file);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            if (count($rows) < 2) {
                $this->command->warn("File kosong: {$file}");
                continue;
            }

            $dataRows = array_slice($rows, 1);
            $records = [];
            $now = now();

            foreach ($dataRows as $row) {
                if (empty($row[2]) && empty($row[1])) {
                    continue;
                }

                $nama = trim($row[2] ?? '');
                $tahunLulus = trim($row[6] ?? '');
                $statusAktifitas = trim($row[20] ?? '');

                if (empty($nama) || empty($tahunLulus)) {
                    continue;
                }

                $exists = DB::table('alumni_bekerja')
                    ->where('npsn', $npsn)
                    ->where('nama_alumni', $nama)
                    ->where('tahun_lulus', $tahunLulus)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $parsed = $this->parseRowByStatus($row, $statusAktifitas);

                $records[] = array_merge([
                    'npsn' => $npsn,
                    'nisn' => trim($row[1] ?? ''),
                    'nama_alumni' => $nama,
                    'kompetensi_keahlian' => trim($row[7] ?? ''),
                    'program_keahlian' => trim($row[8] ?? ''),
                    'bidang_keahlian' => trim($row[9] ?? ''),
                    'jenis_kelamin' => trim($row[14] ?? ''),
                    'tahun_lulus' => $tahunLulus,
                    'status' => $statusAktifitas,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $parsed);
            }

            if (!empty($records)) {
                $chunks = array_chunk($records, 100);
                foreach ($chunks as $chunk) {
                    DB::table('alumni_bekerja')->insert($chunk);
                }
                $totalInserted += count($records);
                $count = count($records);
                $this->command->info(basename($file) . ": {$count} data berhasil di-seed.");
            }
        }

        $this->command->info("Total: {$totalInserted} data alumni SMK 7 Samarinda berhasil di-seed.");
    }

    private function parseRowByStatus(array $row, string $status): array
    {
        $result = [
            'nama_perusahaan' => null,
            'posisi' => null,
            'provinsi_kerja' => null,
            'kota_kerja' => null,
            'negara_kerja' => null,
            'masa_tunggu_bulan' => null,
            'sesuai_keahlian' => null,
            'penghasilan_diatas_umr' => null,
            'nama_pt' => null,
            'jurusan' => null,
            'keselarasan_studi' => null,
            'provinsi_usaha' => null,
            'kota_usaha' => null,
            'negara_usaha' => null,
            'bidang_usaha' => null,
            'jenis_usaha' => null,
            'nama_produk_usaha' => null,
        ];

        switch ($status) {
            case 'Bekerja':
                $result['masa_tunggu_bulan'] = is_numeric($row[22] ?? null) ? (int) $row[22] : null;
                $result['posisi'] = trim($row[24] ?? '');
                $result['nama_perusahaan'] = trim($row[25] ?? '');
                $result['provinsi_kerja'] = trim($row[26] ?? '');
                $result['kota_kerja'] = trim($row[27] ?? '');
                $result['negara_kerja'] = trim($row[28] ?? '');
                $result['sesuai_keahlian'] = trim($row[29] ?? '');
                $result['penghasilan_diatas_umr'] = trim($row[41] ?? '');
                break;

            case 'Melanjutkan Studi sambil Bekerja':
                $result['masa_tunggu_bulan'] = is_numeric($row[22] ?? null) ? (int) $row[22] : null;
                $result['posisi'] = trim($row[24] ?? '');
                $result['provinsi_kerja'] = trim($row[26] ?? '');
                $result['kota_kerja'] = trim($row[27] ?? '');
                $result['negara_kerja'] = trim($row[28] ?? '');
                $result['sesuai_keahlian'] = trim($row[29] ?? '');
                $result['nama_pt'] = trim($row[38] ?? '');
                $result['jurusan'] = trim($row[39] ?? '');
                $result['keselarasan_studi'] = trim($row[40] ?? '');
                $result['penghasilan_diatas_umr'] = trim($row[45] ?? '');
                break;

            case 'Wirausaha':
                $result['provinsi_usaha'] = trim($row[30] ?? '');
                $result['kota_usaha'] = trim($row[31] ?? '');
                $result['negara_usaha'] = trim($row[32] ?? '');
                $result['bidang_usaha'] = trim($row[33] ?? '');
                $result['jenis_usaha'] = trim($row[34] ?? '');
                $result['sesuai_keahlian'] = trim($row[35] ?? '');
                $result['nama_produk_usaha'] = trim($row[36] ?? '');
                $result['penghasilan_diatas_umr'] = trim($row[43] ?? '');
                break;

            case 'Melanjutkan Studi sambil Wirausaha':
                $result['provinsi_usaha'] = trim($row[30] ?? '');
                $result['kota_usaha'] = trim($row[31] ?? '');
                $result['negara_usaha'] = trim($row[32] ?? '');
                $result['bidang_usaha'] = trim($row[33] ?? '');
                $result['jenis_usaha'] = trim($row[34] ?? '');
                $result['sesuai_keahlian'] = trim($row[35] ?? '');
                $result['nama_produk_usaha'] = trim($row[36] ?? '');
                $result['nama_pt'] = trim($row[38] ?? '');
                $result['jurusan'] = trim($row[39] ?? '');
                $result['keselarasan_studi'] = trim($row[40] ?? '');
                $result['penghasilan_diatas_umr'] = trim($row[47] ?? '');
                break;

            case 'Melanjutkan Studi':
                $result['nama_pt'] = trim($row[38] ?? '');
                $result['jurusan'] = trim($row[39] ?? '');
                break;

            case 'Pengangguran':
            case 'Melakukan kegiatan lainnya':
                break;
        }

        return $result;
    }
}
