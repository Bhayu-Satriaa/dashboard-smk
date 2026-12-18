<?php

namespace App\Http\Controllers;

use App\Support\DapodikExcel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Import PKL dari ekspor Dapodik (sheet "Praktek Industri").
 * Kolom dicari lewat nama header, bukan posisi tetap.
 */
class PesertaDidikPklDapodikImportController extends Controller
{
    private const SHEETS = ['Praktek Industri', 'Prakerin', 'PKL'];

    private const ALIASES = [
        'nama_industri' => ['Nama DUDI', 'Nama Industri', 'DUDI', 'Industri'],
        'nama_peserta' => ['Nama Siswa', 'Nama Peserta Didik', 'Nama Peserta'],
        'rombel' => ['Rombel Siswa', 'Rombel', 'Kelas'],
        'tanggal_mulai' => ['Tanggal Mulai', 'Tgl Mulai', 'Tanggal Awal'],
        'tanggal_selesai' => ['Tanggal Selesai', 'Tgl Selesai', 'Tanggal Akhir'],
        'pembimbing_1' => ['Nama Pembimbing I', 'Pembimbing I', 'Pembimbing 1'],
        'pembimbing_2' => ['Nama Pembimbing II', 'Pembimbing II', 'Pembimbing 2'],
        'konsentrasi' => ['Kompetensi Keahlian', 'Konsentrasi Keahlian'],
        'tingkat' => ['Tingkat Pendidikan', 'Tingkat'],
    ];

    private const REQUIRED = ['nama_peserta', 'nama_industri', 'tanggal_mulai'];

    public function showForm()
    {
        return view('peserta-pkl.import-dapodik');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        $path = $request->file('file')->getPathname();
        $hashFile = \App\Support\RiwayatUpload::hashFile($path);
        $namaFile = $request->file('file')->getClientOriginalName();

        $sheet = DapodikExcel::sheet($path, self::SHEETS);
        if (!$sheet) {
            $titles = implode(', ', DapodikExcel::sheetTitles($path));
            return back()->withErrors([
                'file' => 'Sheet "Praktek Industri" tidak ditemukan. Sheet yang ada: ' . $titles,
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
        $tahunAjaran = \App\Support\TahunAjaran::normal((string) $request->input('tahun', '')) ?? \App\Support\TahunAjaran::berjalan();

        $industriMap = DB::table('data_industri')->where('npsn', $npsn)
            ->pluck('id', 'nama_industri')
            ->mapWithKeys(fn ($id, $name) => [strtolower(trim($name)) => $id])
            ->toArray();

        $existing = DB::table('peserta_didik_pkl')->where('npsn', $npsn)
            ->selectRaw("LOWER(CONCAT(nama_peserta, '|', tanggal_mulai)) as k")
            ->pluck('k')->toArray();

        $valid = [];
        $errors = [];

        for ($i = $layout['dataRow']; $i < count($rows); $i++) {
            $row = $rows[$i];
            $rowNumber = $i + 1;

            $get = fn (string $key) => isset($map[$key]) ? trim((string) ($row[$map[$key]] ?? '')) : '';

            $namaSiswa = $get('nama_peserta');
            $namaIndustri = $get('nama_industri');
            $rombel = $get('rombel');

            if ($namaSiswa === '' && $namaIndustri === '') {
                continue;
            }

            $rowErrors = [];

            $kelas = '';
            $konsentrasi = $get('konsentrasi');
            if ($rombel !== '') {
                $parts = preg_split('/\s+/', trim($rombel));
                $kelas = $parts[0] ?? '';
                if ($konsentrasi === '' && isset($parts[1])) {
                    $konsentrasi = $parts[1];
                }
            }

            if ($namaSiswa === '') {
                $rowErrors[] = 'Nama Siswa kosong';
            }
            if ($namaIndustri === '') {
                $rowErrors[] = 'Nama DUDI kosong';
            }
            if ($kelas === '') {
                $rowErrors[] = 'Rombel/Kelas kosong';
            } elseif (strlen($kelas) > 20) {
                $rowErrors[] = 'Kelas maksimal 20 karakter';
            }

            $tanggalMulai = self::parseDate($row[$map['tanggal_mulai']] ?? null);
            $tanggalSelesai = isset($map['tanggal_selesai'])
                ? self::parseDate($row[$map['tanggal_selesai']] ?? null)
                : null;

            if (!$tanggalMulai) {
                $rowErrors[] = 'Tanggal Mulai tidak valid';
            }

            if ($rowErrors === []) {
                $data = [
                    'nama_peserta' => $namaSiswa,
                    'kelas' => $kelas,
                    'konsentrasi_keahlian' => $konsentrasi !== '' ? $konsentrasi : '-',
                    'nama_industri' => $namaIndustri,
                    'data_industri_id' => $industriMap[strtolower($namaIndustri)] ?? null,
                    'nama_pembimbing_1' => $get('pembimbing_1') ?: null,
                    'nama_pembimbing_2' => $get('pembimbing_2') ?: null,
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_selesai' => $tanggalSelesai,
                    // Tahun pelajaran = tahun ajaran yang dipilih operator, bukan tahun
                    // tanggal mulai (di Dapodik tanggal bisa terbawa periode lama DUDI).
                    'tahun_pelajaran' => (int) substr($tahunAjaran, 0, 4),
                    'tahun_ajaran' => $tahunAjaran,
                    'status' => self::statusFor($tanggalMulai, $tanggalSelesai, $tahunAjaran),
                    'rombel' => $rombel,
                ];

                $dup = strtolower($data['nama_peserta'] . '|' . $data['tanggal_mulai']);
                if (in_array($dup, $existing, true)) {
                    $rowErrors[] = 'Data sudah ada (nama + tanggal mulai sama)';
                } else {
                    $valid[] = $data;
                    $existing[] = $dup;
                }
            }

            if ($rowErrors !== []) {
                $errors[] = [
                    'row' => $rowNumber,
                    'data' => ['nama' => $namaSiswa, 'rombel' => $rombel, 'industri' => $namaIndustri],
                    'errors' => $rowErrors,
                ];
            }
        }

        session()->put('import_preview_pkl_dapodik', $valid);
        session()->put('import_tahun_pkl_dapodik', $tahunAjaran);
        session()->put('import_hash_pkl_dapodik', $hashFile);
        session()->put('import_nama_pkl_dapodik', $namaFile);

        $columns = array_map(
            fn ($i) => $layout['headers'][$i] ?? '',
            array_values($map)
        );

        return view('peserta-pkl.import-dapodik-preview', compact('valid', 'errors', 'columns'));
    }

    public function store()
    {
        $rows = session()->pull('import_preview_pkl_dapodik');

        if (!$rows) {
            return redirect()->route('peserta-pkl.import-dapodik.form')
                ->withErrors(['file' => 'Sesi habis. Upload ulang.']);
        }

        $npsn = auth()->user()->npsn;
        $now = now();
        $adaBatch = \Illuminate\Support\Facades\Schema::hasColumn('peserta_didik_pkl', 'upload_batch_id');
        $adaTahunAjaran = \Illuminate\Support\Facades\Schema::hasColumn('peserta_didik_pkl', 'tahun_ajaran');
        $tahunAjaranStore = session()->pull('import_tahun_pkl_dapodik') ?? \App\Support\TahunAjaran::berjalan();
        $riwayatId = \App\Support\RiwayatUpload::catat($npsn, 'penempatan_pkl', [
            'nama_file' => session()->pull('import_nama_pkl_dapodik'),
            'hash_file' => session()->pull('import_hash_pkl_dapodik'),
            'tahun_ajaran' => $tahunAjaranStore,
            'jumlah_baris' => count($rows),
            'status' => 'berhasil',
            'catatan' => 'Import sheet Praktek Industri (Dapodik)',
        ]);

        $insert = array_map(fn ($r) => array_merge([
            'npsn' => $npsn,
            'nama_peserta' => $r['nama_peserta'],
            'kelas' => $r['kelas'],
            'konsentrasi_keahlian' => $r['konsentrasi_keahlian'],
            'nama_industri' => $r['nama_industri'],
            'data_industri_id' => $r['data_industri_id'],
            'nama_pembimbing_1' => $r['nama_pembimbing_1'],
            'nama_pembimbing_2' => $r['nama_pembimbing_2'],
            'tanggal_mulai' => $r['tanggal_mulai'],
            'tanggal_selesai' => $r['tanggal_selesai'],
            'tahun_pelajaran' => $r['tahun_pelajaran'],
            'status' => $r['status'],
            'created_at' => $now,
            'updated_at' => $now,
        ], $adaTahunAjaran && isset($r['tahun_ajaran']) ? ['tahun_ajaran' => $r['tahun_ajaran']] : [],
           $adaBatch ? ['upload_batch_id' => $riwayatId] : []), $rows);

        foreach (array_chunk($insert, 200) as $chunk) {
            DB::table('peserta_didik_pkl')->insertOrIgnore($chunk);
        }

        return redirect()->route('peserta-pkl.index')
            ->with('success', count($insert) . ' data PKL berhasil diimport.');
    }

    private static function parseDate($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
        }

        $value = trim((string) $value);
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $value)) {
            return substr($value, 0, 10);
        }
        if (preg_match('#^(\d{2})[/-](\d{2})[/-](\d{4})$#', $value, $m)) {
            return "{$m[3]}-{$m[2]}-{$m[1]}";
        }

        $ts = strtotime($value);
        return $ts ? date('Y-m-d', $ts) : null;
    }

    private static function statusFor(string $mulai, ?string $selesai, ?string $tahunAjaran = null): string
    {
        $today = now()->toDateString();
        if ($mulai > $today) {
            return 'Belum Mulai';
        }
        if ($selesai && $selesai < $today) {
            // Tanggal selesai terbawa tahun lama (mis. 2023) pada TA berjalan ->
            // data masih aktif, jangan ditandai selesai.
            $awalTA = $tahunAjaran ? substr($tahunAjaran, 0, 4) . '-07-01' : null;
            if ($awalTA !== null && $selesai < $awalTA && $tahunAjaran === \App\Support\TahunAjaran::berjalan()) {
                return 'Sedang Berjalan';
            }
            return 'Selesai';
        }
        return 'Sedang Berjalan';
    }
}