<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlumniBekerjaImportController extends Controller
{
    public function showForm()
    {
        return view('alumni-bekerja.import');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $path = $request->file('file')->getPathname();
        $handle = fopen($path, 'r');

        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $rawFirstLine = fgets($handle);
        if ($rawFirstLine === false) {
            fclose($handle);
            return back()->withErrors(['file' => 'File CSV kosong.']);
        }

        $delimiter = self::detectDelimiter($rawFirstLine);

        $rawFirstLine = trim(mb_convert_encoding($rawFirstLine, 'UTF-8', 'Windows-1252'));

        if (str_starts_with($rawFirstLine, 'sep=')) {
            $rawHeader = fgets($handle);
            if ($rawHeader === false) {
                fclose($handle);
                return back()->withErrors(['file' => 'Header CSV tidak ditemukan.']);
            }
            $rawHeader = trim(mb_convert_encoding($rawHeader, 'UTF-8', 'Windows-1252'));
        } else {
            $rawHeader = $rawFirstLine;
            rewind($handle);
            if ($bom !== "\xEF\xBB\xBF") {
                rewind($handle);
            } else {
                fread($handle, 3);
            }
            fgets($handle);
        }

        $header = str_getcsv($rawHeader, $delimiter);
        $header = array_map('trim', $header);

        if (!$header) {
            fclose($handle);
            return back()->withErrors(['file' => 'Header CSV tidak ditemukan.']);
        }

        $expected = ['nama_alumni', 'tahun_lulus', 'nama_perusahaan', 'posisi', 'status', 'masa_tunggu_bulan', 'sesuai_keahlian', 'penghasilan_diatas_umr', 'nama_pt', 'jurusan'];

        if ($header !== $expected) {
            fclose($handle);
            return back()->withErrors(['file' => 'Header CSV tidak sesuai. Gunakan template yang disediakan.']);
        }

        $rowNumber = 1;
        $valid = [];
        $errors = [];
        $npsn = auth()->user()->npsn;

        $existing = DB::table('alumni_bekerja')
            ->where('npsn', $npsn)
            ->selectRaw("CONCAT(nama_alumni, '|', tahun_lulus) as concat_key")
            ->pluck('concat_key')
            ->map(fn ($v) => strtolower(trim($v)))
            ->toArray();

        while (($line = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rowNumber++;

            $line = array_map(function ($cell) {
                $cell = trim(mb_convert_encoding($cell, 'UTF-8', 'Windows-1252'));
                return str_replace("\xEF\xBB\xBF", '', $cell);
            }, $line);

            if (count($line) < 1 || (count($line) === 1 && $line[0] === '')) {
                continue;
            }

            while (count($line) < 10) {
                $line[] = '';
            }

            $row = array_combine($expected, array_slice($line, 0, 10));
            $rowErrors = [];

            if (empty($row['nama_alumni'])) {
                $rowErrors['nama_alumni'] = 'Wajib diisi';
            } elseif (strlen($row['nama_alumni']) > 120) {
                $rowErrors['nama_alumni'] = 'Maksimal 120 karakter';
            }

            if (empty($row['tahun_lulus'])) {
                $rowErrors['tahun_lulus'] = 'Wajib diisi';
            } elseif (!preg_match('/^\d{4}$/', $row['tahun_lulus'])) {
                $rowErrors['tahun_lulus'] = 'Format tahun YYYY (contoh: 2023)';
            } elseif ((int) $row['tahun_lulus'] < 2000 || (int) $row['tahun_lulus'] > 2030) {
                $rowErrors['tahun_lulus'] = 'Tahun lulus harus antara 2000 - 2030';
            }

            if (empty($row['nama_perusahaan'])) {
                $rowErrors['nama_perusahaan'] = 'Wajib diisi';
            } elseif (strlen($row['nama_perusahaan']) > 150) {
                $rowErrors['nama_perusahaan'] = 'Maksimal 150 karakter';
            }

            if (strlen($row['posisi'] ?? '') > 100) {
                $rowErrors['posisi'] = 'Maksimal 100 karakter';
            }

            $row['posisi'] = $row['posisi'] ?: null;

            $validStatuses = ['bekerja', 'kuliah', 'wirausaha'];
            if (empty($row['status'])) {
                $rowErrors['status'] = 'Wajib diisi';
            } elseif (!in_array($row['status'], $validStatuses)) {
                $rowErrors['status'] = 'Harus: bekerja, kuliah, atau wirausaha';
            }

            if ($row['status'] === 'bekerja') {
                if ($row['masa_tunggu_bulan'] === '' || $row['masa_tunggu_bulan'] === null) {
                    $rowErrors['masa_tunggu_bulan'] = 'Wajib diisi untuk status bekerja';
                } elseif (!is_numeric($row['masa_tunggu_bulan']) || $row['masa_tunggu_bulan'] < 0 || !ctype_digit((string) $row['masa_tunggu_bulan'])) {
                    $rowErrors['masa_tunggu_bulan'] = 'Harus angka bulat >= 0';
                }
            } else {
                $row['masa_tunggu_bulan'] = null;
                $row['nama_perusahaan'] = '-';
                $row['posisi'] = null;
                $row['nama_pt'] = null;
                $row['jurusan'] = null;
            }

            $row['sesuai_keahlian'] = in_array($row['sesuai_keahlian'] ?? '', ['1', 'ya', 'Ya', 'true', 'TRUE', 'Y', 'yes', 'YES']) ? '1' : '0';
            $row['penghasilan_diatas_umr'] = in_array($row['penghasilan_diatas_umr'] ?? '', ['1', 'ya', 'Ya', 'true', 'TRUE', 'Y', 'yes', 'YES']) ? '1' : '0';

            if ($row['status'] === 'kuliah') {
                if (empty($row['nama_pt'])) {
                    $rowErrors['nama_pt'] = 'Wajib diisi untuk status kuliah';
                } elseif (strlen($row['nama_pt']) > 150) {
                    $rowErrors['nama_pt'] = 'Maksimal 150 karakter';
                }
                if (strlen($row['jurusan'] ?? '') > 100) {
                    $rowErrors['jurusan'] = 'Maksimal 100 karakter';
                }
                $row['nama_perusahaan'] = '-';
                $row['posisi'] = null;
                $row['masa_tunggu_bulan'] = null;
                $row['sesuai_keahlian'] = '0';
                $row['penghasilan_diatas_umr'] = '0';
            } else {
                $row['nama_pt'] = null;
                $row['jurusan'] = null;
                $row['nama_perusahaan'] = $row['nama_perusahaan'] ?: '-';
            }

            if (empty($rowErrors)) {
                $dupKey = strtolower(trim($row['nama_alumni'] . '|' . $row['tahun_lulus']));
                if (in_array($dupKey, $existing)) {
                    $rowErrors['nama_alumni'] = 'Data alumni ini sudah ada';
                }
            }

            if (empty($rowErrors)) {
                $valid[] = $row;
            } else {
                $errors[] = [
                    'row' => $rowNumber,
                    'data' => $row,
                    'errors' => $rowErrors,
                ];
            }
        }

        fclose($handle);

        session()->put('import_preview_alumni', $valid);

        return view('alumni-bekerja.import-preview', compact('valid', 'errors'));
    }

    public function store()
    {
        $rows = session()->pull('import_preview_alumni');

        if (!$rows || count($rows) === 0) {
            return redirect()->route('alumni-bekerja.import.form')
                ->withErrors(['file' => 'Sesi habis. Silakan upload ulang.']);
        }

        $npsn = auth()->user()->npsn;
        $insert = [];
        $now = now();

        foreach ($rows as $row) {
            $insert[] = [
                'npsn' => $npsn,
                'nama_alumni' => $row['nama_alumni'],
                'tahun_lulus' => $row['tahun_lulus'],
                'nama_perusahaan' => $row['nama_perusahaan'],
                'posisi' => $row['posisi'],
                'status' => $row['status'],
                'masa_tunggu_bulan' => $row['masa_tunggu_bulan'],
                'sesuai_keahlian' => $row['sesuai_keahlian'],
                'penghasilan_diatas_umr' => $row['penghasilan_diatas_umr'],
                'nama_pt' => $row['nama_pt'],
                'jurusan' => $row['jurusan'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('alumni_bekerja')->insertOrIgnore($insert);

        $count = count($insert);

        return redirect()->route('alumni-bekerja.index')
            ->with('success', "{$count} data berhasil diimport.");
    }

    private static function detectDelimiter(string $line): string
    {
        $delimiters = [',', ';', "\t"];
        $counts = [];

        foreach ($delimiters as $d) {
            $counts[$d] = substr_count($line, $d);
        }

        arsort($counts);

        return array_key_first($counts);
    }
}
