<?php

namespace App\Http\Controllers;

use App\Support\DapodikExcel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Import Data Industri dari ekspor Dapodik (sheet "Relasi DUDI").
 * Kolom dicari lewat nama header, bukan posisi tetap.
 */
class DataIndustriDapodikImportController extends Controller
{
    private const SHEETS = ['Relasi DUDI', 'Relasi Dunia Usaha / Industri', 'DUDI', 'Data Industri'];

    private const ALIASES = [
        'nama_industri' => ['Nama', 'Nama Industri', 'Nama DUDI', 'Nama Perusahaan'],
        'bidang_usaha' => ['Bidang Usaha', 'Bidang'],
        'alamat' => ['Alamat', 'Alamat Industri'],
        'kelurahan' => ['Desa Kelurahan', 'Kelurahan', 'Desa'],
        'kecamatan' => ['Kecamatan/ Kabupaten', 'Kecamatan', 'Kabupaten/Kota', 'Kab/Kota'],
        'kode_pos' => ['Kode Pos'],
        'telepon' => ['No Telpon', 'No Telepon', 'Telepon', 'Telp', 'Telpon'],
        'email' => ['Email', 'E-Mail'],
        'provinsi' => ['Provinsi'],
    ];

    private const REQUIRED = ['nama_industri'];

    public function showForm()
    {
        return view('data-industri.import-dapodik');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        $path = $request->file('file')->getPathname();

        $sheet = DapodikExcel::sheet($path, self::SHEETS);
        if (!$sheet) {
            $titles = implode(', ', DapodikExcel::sheetTitles($path));
            return back()->withErrors([
                'file' => 'Sheet "Relasi DUDI" tidak ditemukan. Sheet yang ada: ' . $titles,
            ]);
        }

        $layout = DapodikExcel::layout($sheet, self::ALIASES);
        $map = DapodikExcel::map($layout['headers'], self::ALIASES);

        $missing = DapodikExcel::missing($map, self::REQUIRED);
        if ($missing) {
            return back()->withErrors([
                'file' => 'Kolom wajib tidak ditemukan: ' . implode(', ', $missing)
                    . '. Kolom terbaca: ' . implode(' | ', array_filter($layout['headers'])),
            ]);
        }

        $rows = $sheet->toArray();
        $npsn = auth()->user()->npsn;

        $existing = DB::table('data_industri')->where('npsn', $npsn)
            ->pluck('nama_industri')
            ->map(fn ($v) => strtolower(trim($v)))
            ->toArray();

        $valid = [];
        $errors = [];

        for ($i = $layout['dataRow']; $i < count($rows); $i++) {
            $row = $rows[$i];
            $rowNumber = $i + 1;

            $get = fn (string $key) => isset($map[$key]) ? trim((string) ($row[$map[$key]] ?? '')) : '';

            $nama = $get('nama_industri');
            if ($nama === '') {
                continue;
            }

            $rowErrors = [];
            if (mb_strlen($nama) > 150) {
                $rowErrors[] = 'Nama industri maksimal 150 karakter';
            }

            $data = [
                'nama_industri' => mb_substr($nama, 0, 150),
                'bidang_usaha' => self::cut($get('bidang_usaha'), 150),
                'alamat_industri' => mb_substr($get('alamat'), 0, 500) ?: '-',
                'kelurahan' => self::cut($get('kelurahan'), 80),
                'kab_kota' => mb_substr($get('kecamatan') ?: '-', 0, 80),
                'provinsi' => mb_substr($get('provinsi') ?: 'Kalimantan Timur', 0, 80),
                'email_industri' => self::cut($get('email'), 120),
                'no_telepon_industri' => self::cut($get('telepon'), 20),
            ];

            if (in_array(strtolower($nama), $existing, true)) {
                $rowErrors[] = 'Industri sudah ada';
            } else {
                $valid[] = $data;
                $existing[] = strtolower($nama);
            }

            if ($rowErrors !== []) {
                $errors[] = [
                    'row' => $rowNumber,
                    'data' => ['nama' => $nama, 'kab_kota' => $data['kab_kota']],
                    'errors' => $rowErrors,
                ];
            }
        }

        session()->put('import_preview_industri_dapodik', $valid);

        $columns = array_map(fn ($i) => $layout['headers'][$i] ?? '', array_values($map));

        return view('data-industri.import-dapodik-preview', compact('valid', 'errors', 'columns'));
    }

    public function store()
    {
        $rows = session()->pull('import_preview_industri_dapodik');

        if (!$rows) {
            return redirect()->route('data-industri.import-dapodik.form')
                ->withErrors(['file' => 'Sesi habis. Upload ulang.']);
        }

        $npsn = auth()->user()->npsn;
        $now = now();

        $insert = array_map(fn ($r) => $r + [
            'npsn' => $npsn,
            'created_at' => $now,
            'updated_at' => $now,
        ], $rows);

        foreach (array_chunk($insert, 200) as $chunk) {
            DB::table('data_industri')->insert($chunk);
        }

        return redirect()->route('data-industri.index')
            ->with('success', count($insert) . ' data industri berhasil diimport dari dapodik.');
    }

    private static function cut(string $v, int $len): ?string
    {
        if ($v === '' || $v === '-') {
            return null;
        }
        return mb_substr($v, 0, $len);
    }
}