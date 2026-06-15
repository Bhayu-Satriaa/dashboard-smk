<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesertaDidikPklImportController extends Controller
{
    private static $industriMap = [];

    public function showForm()
    {
        return view('peserta-pkl.import');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $path = $request->file('file')->getPathname();
        $handle = fopen($path, 'r');

        $validYears = ['2023', '2024', '2025', '2026'];
        $validStatuses = ['Belum Mulai', 'Sedang Berjalan', 'Selesai'];

        $npsn = auth()->user()->npsn;

        self::$industriMap = DB::table('data_industri')
            ->where('npsn', $npsn)
            ->pluck('id', 'nama_industri')
            ->mapWithKeys(fn ($id, $name) => [strtolower($name) => $id])
            ->toArray();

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

        $expected = ['nama_peserta', 'kelas', 'konsentrasi_keahlian', 'nama_industri', 'tanggal_mulai', 'tanggal_selesai', 'tahun_pelajaran', 'status'];

        if ($header !== $expected) {
            fclose($handle);
            return back()->withErrors(['file' => 'Header CSV tidak sesuai. Gunakan template yang disediakan.']);
        }

        $rowNumber = 1;
        $valid = [];
        $errors = [];
        $npsn = auth()->user()->npsn;

        $existing = DB::table('peserta_didik_pkl')
            ->where('npsn', $npsn)
            ->selectRaw("CONCAT(nama_peserta, '|', tanggal_mulai) as concat_key")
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

            while (count($line) < 8) {
                $line[] = '';
            }

            $row = array_combine($expected, array_slice($line, 0, 8));
            $rowErrors = [];

            if (empty($row['nama_peserta'])) {
                $rowErrors['nama_peserta'] = 'Wajib diisi';
            } elseif (strlen($row['nama_peserta']) > 120) {
                $rowErrors['nama_peserta'] = 'Maksimal 120 karakter';
            }

            if (empty($row['kelas'])) {
                $rowErrors['kelas'] = 'Wajib diisi';
            } elseif (strlen($row['kelas']) > 20) {
                $rowErrors['kelas'] = 'Maksimal 20 karakter';
            }

            if (empty($row['konsentrasi_keahlian'])) {
                $rowErrors['konsentrasi_keahlian'] = 'Wajib diisi';
            } elseif (strlen($row['konsentrasi_keahlian']) > 180) {
                $rowErrors['konsentrasi_keahlian'] = 'Maksimal 180 karakter';
            }

            if (empty($row['nama_industri'])) {
                $rowErrors['nama_industri'] = 'Wajib diisi';
            } elseif (strlen($row['nama_industri']) > 150) {
                $rowErrors['nama_industri'] = 'Maksimal 150 karakter';
            } elseif (!isset(self::$industriMap[strtolower($row['nama_industri'])])) {
                $rowErrors['nama_industri'] = 'Industri tidak terdaftar di Data Industri';
            }

            if (empty($row['tanggal_mulai'])) {
                $rowErrors['tanggal_mulai'] = 'Wajib diisi';
            } else {
                $parsed = self::parseDate($row['tanggal_mulai']);
                if (!$parsed) {
                    $rowErrors['tanggal_mulai'] = 'Format tidak valid (YYYY-MM-DD atau DD/MM/YYYY)';
                } else {
                    $row['tanggal_mulai'] = $parsed;
                }
            }

            if (!empty($row['tanggal_selesai'])) {
                $parsed = self::parseDate($row['tanggal_selesai']);
                if (!$parsed) {
                    $rowErrors['tanggal_selesai'] = 'Format tidak valid (YYYY-MM-DD atau DD/MM/YYYY)';
                } elseif (!empty($row['tanggal_mulai']) && $parsed < $row['tanggal_mulai']) {
                    $rowErrors['tanggal_selesai'] = 'Tidak boleh sebelum tanggal mulai';
                } else {
                    $row['tanggal_selesai'] = $parsed;
                }
            }

            if (empty($row['tahun_pelajaran'])) {
                $rowErrors['tahun_pelajaran'] = 'Wajib diisi';
            } elseif (!in_array($row['tahun_pelajaran'], $validYears)) {
                $rowErrors['tahun_pelajaran'] = 'Hanya 2023, 2024, 2025, atau 2026';
            }

            if (empty($row['status'])) {
                $rowErrors['status'] = 'Wajib diisi';
            } elseif (!in_array($row['status'], $validStatuses)) {
                $rowErrors['status'] = 'Hanya: Belum Mulai, Sedang Berjalan, atau Selesai';
            }

            $row['tanggal_selesai'] = $row['tanggal_selesai'] ?: null;

            if (empty($rowErrors)) {
                $dupKey = strtolower(trim($row['nama_peserta'] . '|' . $row['tanggal_mulai']));
                if (in_array($dupKey, $existing)) {
                    $rowErrors['nama_peserta'] = 'Data sudah ada';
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

        session()->put('import_preview_pkl', $valid);

        return view('peserta-pkl.import-preview', compact('valid', 'errors'));
    }

    public function store()
    {
        $rows = session()->pull('import_preview_pkl');

        if (!$rows || count($rows) === 0) {
            return redirect()->route('peserta-pkl.import.form')
                ->withErrors(['file' => 'Sesi habis. Silakan upload ulang.']);
        }

        $npsn = auth()->user()->npsn;
        $insert = [];
        $now = now();

        $industriMap = DB::table('data_industri')
            ->where('npsn', $npsn)
            ->pluck('id', 'nama_industri')
            ->mapWithKeys(fn ($id, $name) => [strtolower($name) => $id])
            ->toArray();

        foreach ($rows as $row) {
            $industriId = $industriMap[strtolower($row['nama_industri'])] ?? null;

            $insert[] = [
                'npsn' => $npsn,
                'nama_peserta' => $row['nama_peserta'],
                'kelas' => $row['kelas'],
                'konsentrasi_keahlian' => $row['konsentrasi_keahlian'],
                'data_industri_id' => $industriId,
                'nama_industri' => $row['nama_industri'],
                'tanggal_mulai' => $row['tanggal_mulai'],
                'tanggal_selesai' => $row['tanggal_selesai'],
                'tahun_pelajaran' => $row['tahun_pelajaran'],
                'status' => $row['status'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('peserta_didik_pkl')->insertOrIgnore($insert);

        $count = count($insert);

        return redirect()->route('peserta-pkl.index')
            ->with('success', "{$count} data berhasil diimport.");
    }

    private static function parseDate(string $value): ?string
    {
        $value = trim($value);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }

        if (preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $value, $m)) {
            return "{$m[3]}-{$m[2]}-{$m[1]}";
        }

        return null;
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
