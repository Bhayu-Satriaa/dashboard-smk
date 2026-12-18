<?php

namespace App\Http\Controllers;

use App\Models\AlumniBekerja;
use Illuminate\Http\Request;

class AlumniBekerjaController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $tahunAktif = $request->query('tahun');
        $rentang = $request->query('rentang'); // 3 = tiga tahun terakhir
        $search = $request->query('search');
        $statusFilter = $request->query('status');
        $keahlianFilter = $request->query('keahlian');
        $umrFilter = $request->query('umr');
        $sortField = $request->query('sort', 'created_at');
        $sortDirection = $request->query('direction', 'desc');

        $allowedSorts = ['nama_alumni', 'tahun_lulus', 'status', 'masa_tunggu_bulan', 'sesuai_keahlian', 'penghasilan_diatas_umr', 'kompetensi_keahlian', 'created_at'];
        if (!in_array($sortField, $allowedSorts)) {
            $sortField = 'created_at';
        }
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query = \App\Support\Visibilitas::filter(AlumniBekerja::where('npsn', $npsn), 'alumni_bekerja', $npsn);

        if ($tahunAktif) {
            $query->where('tahun_lulus', $tahunAktif);
        } elseif ($rentang === '3') {
            $query->whereIn('tahun_lulus', self::tigaTahunTerakhir($npsn));
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_alumni', 'like', "%{$search}%")
                  ->orWhere('nama_perusahaan', 'like', "%{$search}%")
                  ->orWhere('posisi', 'like', "%{$search}%")
                  ->orWhere('nama_pt', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
            });
        }

        // Filter status dipecah eksplisit per status mentah tracer.
        $statusOpsi = [
            'bekerja' => 'Bekerja',
            'kuliah' => 'Melanjutkan studi (kuliah)',
            'wirausaha' => 'Wirausaha',
            'kuliah_bekerja' => 'Melanjutkan studi sambil bekerja',
            'kuliah_wirausaha' => 'Melanjutkan studi sambil wirausaha',
            'pengangguran' => 'Belum bekerja',
        ];
        if ($statusFilter) {
            $query->where(function ($q) use ($statusFilter) {
                switch ($statusFilter) {
                    case 'bekerja':
                        $q->where('status', 'Bekerja');
                        break;
                    case 'kuliah':
                        $q->where('status', 'Melanjutkan Studi');
                        break;
                    case 'wirausaha':
                        $q->where('status', 'Wirausaha');
                        break;
                    case 'kuliah_bekerja':
                        $q->where('status', 'Melanjutkan Studi sambil Bekerja');
                        break;
                    case 'kuliah_wirausaha':
                        $q->where('status', 'Melanjutkan Studi sambil Wirausaha');
                        break;
                    case 'pengangguran':
                        $q->where('status', 'Pengangguran');
                        break;
                    default:
                        $q->where('status', $statusFilter);
                }
            });
        }

        if ($keahlianFilter) {
            if ($keahlianFilter === 'selaras') {
                $query->whereIn('sesuai_keahlian', ['Selaras', 'Sangat Selaras']);
            } elseif ($keahlianFilter === 'tidak_selaras') {
                $query->whereIn('sesuai_keahlian', ['Tidak Selaras', 'Sangat Tidak Selaras']);
            }
        }

        if ($umrFilter === 'ya') {
            $query->where('penghasilan_diatas_umr', 'like', '%Sama dengan atau lebih dari UMP%');
        } elseif ($umrFilter === 'tidak') {
            $query->where('penghasilan_diatas_umr', 'like', '%Kurang dari UMP%');
        }

        $data = $query->orderBy($sortField, $sortDirection)
                    ->paginate(15)
                    ->appends([
                        'tahun' => $tahunAktif,
                        'search' => $search,
                        'status' => $statusFilter,
                        'keahlian' => $keahlianFilter,
                        'umr' => $umrFilter,
                        'sort' => $sortField,
                        'direction' => $sortDirection,
                    ]);

        $querySummary = \App\Support\Visibilitas::filter(AlumniBekerja::where('npsn', $npsn), 'alumni_bekerja', $npsn);
        if ($tahunAktif) {
            $querySummary->where('tahun_lulus', $tahunAktif);
        } elseif ($rentang === '3') {
            $querySummary->whereIn('tahun_lulus', self::tigaTahunTerakhir($npsn));
        }

        $summary = [
            'total' => (clone $querySummary)->count(),
            'bekerja' => (clone $querySummary)->whereIn('status', ['Bekerja', 'Melanjutkan Studi sambil Bekerja'])->count(),
            'bekerja_cepat' => (clone $querySummary)->whereIn('status', ['Bekerja', 'Melanjutkan Studi sambil Bekerja'])
                ->where('masa_tunggu_bulan', '<', 3)
                ->whereNotNull('masa_tunggu_bulan')
                ->count(),
            'sesuai_keahlian' => (clone $querySummary)->whereIn('sesuai_keahlian', ['Selaras', 'Sangat Selaras'])->count(),
            'penghasilan_ump' => (clone $querySummary)->where('penghasilan_diatas_umr', 'like', '%Sama dengan atau lebih dari UMP%')->count(),
            'kuliah' => (clone $querySummary)->whereIn('status', ['Melanjutkan Studi', 'Melanjutkan Studi sambil Bekerja', 'Melanjutkan Studi sambil Wirausaha'])->count(),
            'wirausaha' => (clone $querySummary)->whereIn('status', ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha'])->count(),
        ];

        $tahunList = \App\Support\Visibilitas::filter(AlumniBekerja::where('npsn', $npsn), 'alumni_bekerja', $npsn)
                        ->distinct()
                        ->orderBy('tahun_lulus', 'asc')
                        ->pluck('tahun_lulus')
                        ->toArray();

        return view('alumni-bekerja.index', compact('data', 'summary', 'statusOpsi', 'tahunList', 'tahunAktif', 'rentang', 'search', 'statusFilter', 'keahlianFilter', 'umrFilter', 'sortField', 'sortDirection'));
    }

    /**
     * Tahun lulus terbesar (3 tahun kalender terakhir yang ada datanya).
     */
    private static function tigaTahunTerakhir(string $npsn): array
    {
        return \App\Support\Visibilitas::filter(AlumniBekerja::where('npsn', $npsn), 'alumni_bekerja', $npsn)
            ->distinct()
            ->orderBy('tahun_lulus', 'desc')
            ->limit(3)
            ->pluck('tahun_lulus')
            ->toArray();
    }

    public function show($id)
    {
        $item = AlumniBekerja::where('npsn', auth()->user()->npsn)->findOrFail($id);
        return view('alumni-bekerja.show', compact('item'));
    }

    public function edit($id)
    {
        $item = AlumniBekerja::where('npsn', auth()->user()->npsn)->findOrFail($id);
        return view('alumni-bekerja.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = AlumniBekerja::where('npsn', auth()->user()->npsn)->findOrFail($id);

        $validated = $request->validate([
            'nama_alumni' => 'required|string|max:120',
            'tahun_lulus' => 'required|string|max:4',
            'status' => 'required|string|max:50',
            'kompetensi_keahlian' => 'nullable|string|max:100',
            'program_keahlian' => 'nullable|string|max:100',
            'bidang_keahlian' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|string|max:1',
            'nama_perusahaan' => 'nullable|string|max:150',
            'posisi' => 'nullable|string|max:100',
            'provinsi_kerja' => 'nullable|string|max:100',
            'kota_kerja' => 'nullable|string|max:100',
            'negara_kerja' => 'nullable|string|max:100',
            'masa_tunggu_bulan' => 'nullable|integer|min:0',
            'sesuai_keahlian' => 'nullable|string|max:30',
            'penghasilan_diatas_umr' => 'nullable|string|max:50',
            'nama_pt' => 'nullable|string|max:150',
            'jurusan' => 'nullable|string|max:100',
            'keselarasan_studi' => 'nullable|string|max:30',
            'provinsi_usaha' => 'nullable|string|max:100',
            'kota_usaha' => 'nullable|string|max:100',
            'negara_usaha' => 'nullable|string|max:100',
            'bidang_usaha' => 'nullable|string|max:100',
            'jenis_usaha' => 'nullable|string|max:100',
            'nama_produk_usaha' => 'nullable|string|max:150',
        ]);

        $item->update($validated);

        return redirect()->route('alumni-bekerja.show', $item->id)
            ->with('success', 'Data alumni berhasil diupdate.');
    }

    public function destroy($id)
    {
        $item = AlumniBekerja::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $item->delete();

        return redirect()->route('alumni-bekerja.index')
            ->with('success', 'Data alumni berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $npsn = auth()->user()->npsn;
        $tahunAktif = $request->query('tahun');
        $rentang = $request->query('rentang');
        $statusFilter = $request->query('status');

        $query = \App\Support\Visibilitas::filter(AlumniBekerja::where('npsn', $npsn), 'alumni_bekerja', $npsn);
        if ($tahunAktif) {
            $query->where('tahun_lulus', $tahunAktif);
        } elseif ($rentang === '3') {
            $query->whereIn('tahun_lulus', self::tigaTahunTerakhir($npsn));
        }
        if ($statusFilter) {
            switch ($statusFilter) {
                case 'bekerja':
                    $query->whereIn('status', ['Bekerja', 'Melanjutkan Studi sambil Bekerja']);
                    break;
                case 'wirausaha':
                    $query->whereIn('status', ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha']);
                    break;
                default:
                    $query->where('status', $statusFilter);
            }
        }

        $data = $query->orderBy('tahun_lulus', 'desc')->get();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['No', 'NISN', 'Nama', 'Kompetensi Keahlian', 'Program Keahlian', 'Bidang Keahlian', 'Jenis Kelamin', 'Tahun Lulus', 'Status', 'Perusahaan/PT/Usaha', 'Posisi/Jurusan/Bidang', 'Masa Tunggu', 'Sesuai Keahlian', 'Penghasilan UMP', 'Provinsi', 'Kota'];
        foreach ($headers as $col => $h) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1);
            $sheet->setCellValue($colLetter . '1', $h);
            $sheet->getStyle($colLetter . '1')->getFont()->setBold(true);
        }

        foreach ($data as $idx => $item) {
            $row = $idx + 2;
            $sheet->setCellValue('A' . $row, $idx + 1);
            $sheet->setCellValue('B' . $row, $item->nisn);
            $sheet->setCellValue('C' . $row, $item->nama_alumni);
            $sheet->setCellValue('D' . $row, $item->kompetensi_keahlian);
            $sheet->setCellValue('E' . $row, $item->program_keahlian);
            $sheet->setCellValue('F' . $row, $item->bidang_keahlian);
            $sheet->setCellValue('G' . $row, $item->jenis_kelamin);
            $sheet->setCellValue('H' . $row, $item->tahun_lulus);
            $sheet->setCellValue('I' . $row, $item->status);

            if (in_array($item->status, ['Bekerja', 'Melanjutkan Studi sambil Bekerja'])) {
                $sheet->setCellValue('J' . $row, $item->nama_perusahaan);
                $sheet->setCellValue('K' . $row, $item->posisi);
            } elseif (in_array($item->status, ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha'])) {
                $sheet->setCellValue('J' . $row, $item->nama_produk_usaha);
                $sheet->setCellValue('K' . $row, $item->bidang_usaha);
            } else {
                $sheet->setCellValue('J' . $row, $item->nama_pt);
                $sheet->setCellValue('K' . $row, $item->jurusan);
            }

            $sheet->setCellValue('L' . $row, $item->masa_tunggu_bulan);
            $sheet->setCellValue('M' . $row, $item->sesuai_keahlian);
            $sheet->setCellValue('N' . $row, $item->penghasilan_diatas_umr);

            if (in_array($item->status, ['Bekerja', 'Melanjutkan Studi sambil Bekerja'])) {
                $sheet->setCellValue('O' . $row, $item->provinsi_kerja);
                $sheet->setCellValue('P' . $row, $item->kota_kerja);
            } elseif (in_array($item->status, ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha'])) {
                $sheet->setCellValue('O' . $row, $item->provinsi_usaha);
                $sheet->setCellValue('P' . $row, $item->kota_usaha);
            }
        }

        // Cegah formula injection: semua sel teks (kolom B..P) ditulis sebagai string literal.
        $lastRow = $sheet->getHighestDataRow();
        for ($r = 2; $r <= $lastRow; $r++) {
            foreach (range('B', 'P') as $col) {
                $cell = $sheet->getCell($col . $r);
                $val = $cell->getValue();
                if (is_string($val)) {
                    $cell->setValueExplicit($val, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                }
            }
        }

        foreach (range('A', 'P') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'alumni_export_' . ($tahunAktif ?? 'semua') . '.xlsx';
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
