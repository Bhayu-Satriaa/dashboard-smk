<?php

namespace App\Http\Controllers;

use App\Models\AlumniBekerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class AlumniBekerjaExcelImportController extends Controller
{
    public function showForm()
    {
        return view('alumni-bekerja.import-excel');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        $file = $request->file('file');
        \App\Support\DapodikExcel::guard($file->getPathname());
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        if (count($rows) < 2) {
            return back()->withErrors(['file' => 'File Excel kosong atau tidak memiliki data.']);
        }

        $header = $rows[0];
        $dataRows = array_slice($rows, 1);
        $npsn = auth()->user()->npsn;

        $validRows = [];
        $errorRows = [];

        foreach ($dataRows as $index => $row) {
            $rowNumber = $index + 2;
            
            if (empty($row[0]) && empty($row[2])) {
                continue;
            }

            $nama = trim($row[2] ?? '');
            $tahunLulus = trim($row[6] ?? '');
            $statusAktifitas = trim($row[20] ?? '');

            if (empty($nama)) {
                $errorRows[$rowNumber] = ['errors' => ['Nama tidak boleh kosong'], 'data' => $row];
                continue;
            }

            $parsed = $this->parseRowByStatus($row, $statusAktifitas);
            
            $record = array_merge([
                'npsn' => $npsn,
                'nisn' => trim($row[1] ?? ''),
                'nama_alumni' => $nama,
                'kompetensi_keahlian' => trim($row[7] ?? ''),
                'program_keahlian' => trim($row[8] ?? ''),
                'bidang_keahlian' => trim($row[9] ?? ''),
                'jenis_kelamin' => trim($row[14] ?? ''),
                'tahun_lulus' => $tahunLulus,
                'status' => $statusAktifitas,
            ], $parsed);

            $exists = AlumniBekerja::where('npsn', $npsn)
                ->where('nama_alumni', $nama)
                ->where('tahun_lulus', $tahunLulus)
                ->exists();

            if ($exists) {
                $errorRows[$rowNumber] = ['errors' => ['Data sudah ada di database'], 'data' => $row];
            } else {
                $validRows[$rowNumber] = $record;
            }
        }

        // Validasi angkatan: tahun lulus tidak boleh di masa depan.
        $angkatan = [];
        foreach ($validRows as $r) {
            $t = (string) ($r['tahun_lulus'] ?? '');
            if (preg_match('/^\d{4}$/', $t)) {
                $angkatan[$t] = true;
            }
        }
        $angkatan = array_keys($angkatan);
        sort($angkatan);

        $tahunIni = (int) date('Y');
        $masaDepan = array_values(array_filter($angkatan, fn ($t) => (int) $t > $tahunIni));
        if ($masaDepan !== []) {
            return back()->withErrors([
                'file' => 'File memuat angkatan ' . implode(', ', $masaDepan)
                    . ' yang belum terjadi (tahun sekarang ' . $tahunIni . '). Periksa kembali file tracer-nya.',
            ])->withInput();
        }

        // Beri tahu angkatan mana yang sudah punya data (baris lama tetap disimpan).
        $sudahAda = AlumniBekerja::where('npsn', $npsn)
            ->whereIn('tahun_lulus', $angkatan)
            ->selectRaw('tahun_lulus, COUNT(*) c')
            ->groupBy('tahun_lulus')
            ->pluck('c', 'tahun_lulus')
            ->all();

        session([
            'alumni_excel_import_data' => $validRows,
            'alumni_excel_angkatan' => $angkatan,
        ]);

        return view('alumni-bekerja.import-excel-preview', compact('validRows', 'errorRows', 'angkatan', 'sudahAda'));
    }

    public function store()
    {
        $data = session('alumni_excel_import_data');

        if (empty($data)) {
            return redirect()->route('alumni-bekerja.import-excel.form')
                ->withErrors(['file' => 'Tidak ada data untuk diimport. Silakan upload ulang.']);
        }

        $lock = Cache::lock('alumni-excel-import:' . auth()->user()->npsn, 60);
        if (! $lock->get()) {
            return redirect()->route('alumni-bekerja.import-excel.form')
                ->withErrors(['file' => 'Import lain sedang diproses. Tunggu sebentar lalu coba lagi.']);
        }

        try {
            $totalInserted = 0;
            DB::transaction(function () use ($data, &$totalInserted) {
                foreach (array_chunk($data, 100) as $chunk) {
                    AlumniBekerja::insert($chunk);
                    $totalInserted += count($chunk);
                }
            });

            $angkatan = session('alumni_excel_angkatan', []);
            session()->forget(['alumni_excel_import_data', 'alumni_excel_angkatan']);
        } finally {
            $lock->release();
        }

        $pesanAngkatan = $angkatan !== [] ? ' Angkatan: ' . implode(', ', $angkatan) . '.' : '';

        return redirect()->route('alumni-bekerja.index')
            ->with('success', "Berhasil mengimport {$totalInserted} data alumni dari Excel.{$pesanAngkatan}");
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
                // [22] Masa Tunggu, [24] Jabatan, [25] Nama Tempat Kerja
                // [26] Provinsi Kerja, [27] Kota Kerja, [28] Negara Kerja
                // [29] Keselarasan Kerja, [41] Pendapatan Bekerja UMP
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
                // [22] Masa Tunggu, [24] Jabatan
                // [26] Provinsi Kerja, [27] Kota Kerja, [28] Negara Kerja
                // [29] Keselarasan Kerja
                // [37] Jenjang, [38] Nama PT, [39] Prodi, [40] Keselarasan Studi
                // [45] Pendapatan Studi Sambil Bekerja UMP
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
                // [30] Provinsi Usaha, [31] Kota Usaha, [32] Negara Usaha
                // [33] Bidang Usaha, [34] Jenis Usaha, [35] Keselarasan Usaha
                // [36] Nama Produk Usaha, [43] Pendapatan Wirausaha UMP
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
                // [30] Provinsi Usaha, [31] Kota Usaha, [32] Negara Usaha
                // [33] Bidang Usaha, [34] Jenis Usaha, [35] Keselarasan Usaha
                // [36] Nama Produk Usaha
                // [37] Jenjang, [38] Nama PT, [39] Prodi, [40] Keselarasan Studi
                // [47] Pendapatan Studi Sambil Berwirausaha UMP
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
                // [38] Nama PT, [39] Prodi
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
