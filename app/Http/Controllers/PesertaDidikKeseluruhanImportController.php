<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesertaDidikKeseluruhanImportController extends Controller
{
    public function showForm()
    {
        return view('peserta-keseluruhan.import');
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

        $expected = ['tahun_ajaran', 'jumlah_kelas_x', 'jumlah_kelas_xi', 'jumlah_kelas_xii'];

        if ($header !== $expected) {
            fclose($handle);
            return back()->withErrors(['file' => 'Header CSV tidak sesuai. Gunakan template yang disediakan.']);
        }

        $rowNumber = 1;
        $valid = [];
        $errors = [];
        $npsn = auth()->user()->npsn;

        $existing = DB::table('peserta_didik_keseluruhan')
            ->where('npsn', $npsn)
            ->pluck('tahun_ajaran')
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

            while (count($line) < 4) {
                $line[] = '';
            }

            $row = array_combine($expected, array_slice($line, 0, 4));
            $rowErrors = [];

            if (empty($row['tahun_ajaran'])) {
                $rowErrors['tahun_ajaran'] = 'Wajib diisi';
            } elseif (!preg_match('/^\d{4}\/\d{4}$/', $row['tahun_ajaran'])) {
                $rowErrors['tahun_ajaran'] = 'Format harus YYYY/YYYY (contoh: 2024/2025)';
            } elseif (in_array(strtolower(trim($row['tahun_ajaran'])), $existing)) {
                $rowErrors['tahun_ajaran'] = 'Data tahun ajaran ini sudah ada';
            }

            if (!isset($row['jumlah_kelas_x']) || $row['jumlah_kelas_x'] === '' || $row['jumlah_kelas_x'] === null) {
                $rowErrors['jumlah_kelas_x'] = 'Wajib diisi';
            } elseif (!is_numeric($row['jumlah_kelas_x']) || $row['jumlah_kelas_x'] < 0 || !ctype_digit((string) $row['jumlah_kelas_x'])) {
                $rowErrors['jumlah_kelas_x'] = 'Harus angka bulat >= 0';
            }

            if (!isset($row['jumlah_kelas_xi']) || $row['jumlah_kelas_xi'] === '' || $row['jumlah_kelas_xi'] === null) {
                $rowErrors['jumlah_kelas_xi'] = 'Wajib diisi';
            } elseif (!is_numeric($row['jumlah_kelas_xi']) || $row['jumlah_kelas_xi'] < 0 || !ctype_digit((string) $row['jumlah_kelas_xi'])) {
                $rowErrors['jumlah_kelas_xi'] = 'Harus angka bulat >= 0';
            }

            if (!isset($row['jumlah_kelas_xii']) || $row['jumlah_kelas_xii'] === '' || $row['jumlah_kelas_xii'] === null) {
                $rowErrors['jumlah_kelas_xii'] = 'Wajib diisi';
            } elseif (!is_numeric($row['jumlah_kelas_xii']) || $row['jumlah_kelas_xii'] < 0 || !ctype_digit((string) $row['jumlah_kelas_xii'])) {
                $rowErrors['jumlah_kelas_xii'] = 'Harus angka bulat >= 0';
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

        session()->put('import_preview_keseluruhan', $valid);

        return view('peserta-keseluruhan.import-preview', compact('valid', 'errors'));
    }

    public function store()
    {
        $rows = session()->pull('import_preview_keseluruhan');

        if (!$rows || count($rows) === 0) {
            return redirect()->route('peserta-keseluruhan.import.form')
                ->withErrors(['file' => 'Sesi habis. Silakan upload ulang.']);
        }

        $npsn = auth()->user()->npsn;
        $insert = [];
        $now = now();

        foreach ($rows as $row) {
            $insert[] = [
                'npsn' => $npsn,
                'tahun_ajaran' => $row['tahun_ajaran'],
                'jumlah_kelas_x' => (int) $row['jumlah_kelas_x'],
                'jumlah_kelas_xi' => (int) $row['jumlah_kelas_xi'],
                'jumlah_kelas_xii' => (int) $row['jumlah_kelas_xii'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('peserta_didik_keseluruhan')->insertOrIgnore($insert);

        $count = count($insert);

        return redirect()->route('peserta-keseluruhan.index')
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
