<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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

        $password = Str::password(16, symbols: false);
        $created = DB::table('akun_sekolah')->insertOrIgnore([
            'npsn' => $npsn,
            'password' => Hash::make($password),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($created) {
            $dir = storage_path('logs');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $path = $dir . '/seed-password-sekolah-' . now()->format('Ymd-His') . '.csv';
            file_put_contents($path, "npsn,password\n{$npsn},{$password}\n");
            chmod($path, 0600);
            $this->command?->warn("Akun sekolah {$npsn} dibuat. Password acak tersimpan di: {$path}");
        }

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
