<?php

namespace App\Http\Controllers;

use App\Models\DataIndustri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataIndustriImportController extends Controller
{
    public function showForm()
    {
        return view('data-industri.import');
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

        $rawHeader = fgets($handle);
        if ($rawHeader === false) {
            fclose($handle);
            return back()->withErrors(['file' => 'File CSV kosong.']);
        }

        $delimiter = self::detectDelimiter($rawHeader);

        $rawHeader = trim(mb_convert_encoding($rawHeader, 'UTF-8', 'Windows-1252'));

        $header = str_getcsv($rawHeader, $delimiter);
        $header = array_map('trim', $header);

        if (!$header) {
            fclose($handle);
            return back()->withErrors(['file' => 'Header CSV tidak ditemukan.']);
        }

        $expected = ['nama_industri', 'bidang_usaha', 'alamat_industri', 'kelurahan', 'kab_kota', 'provinsi', 'email_industri', 'no_telepon_industri'];

        if ($header !== $expected) {
            fclose($handle);
            return back()->withErrors(['file' => 'Header CSV tidak sesuai. Gunakan template yang disediakan.']);
        }

        $rowNumber = 1;
        $valid = [];
        $errors = [];
        $npsn = auth()->user()->npsn;

        $existing = DB::table('data_industri')
            ->where('npsn', $npsn)
            ->pluck('nama_industri')
            ->map(fn ($v) => strtolower(trim($v)))
            ->toArray();

        while (($line = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rowNumber++;

            $line = array_map(function ($cell) {
                $cell = trim(mb_convert_encoding($cell, 'UTF-8', 'Windows-1252'));
                return str_replace("\xEF\xBB\xBF", '', $cell);
            }, $line);

            if (count($line) < 4 || (count($line) === 1 && empty($line[0]))) {
                continue;
            }

            while (count($line) < 8) {
                $line[] = '';
            }

            $row = array_combine($expected, array_slice($line, 0, 8));
            $rowErrors = [];

            if (empty($row['nama_industri'])) {
                $rowErrors['nama_industri'] = 'Nama industri wajib diisi';
            } elseif (strlen($row['nama_industri']) > 150) {
                $rowErrors['nama_industri'] = 'Maksimal 150 karakter';
            } elseif (in_array(strtolower(trim($row['nama_industri'])), $existing)) {
                $rowErrors['nama_industri'] = 'Data sudah ada';
            }

            if (empty($row['alamat_industri'])) {
                $rowErrors['alamat_industri'] = 'Alamat industri wajib diisi';
            }

            if (empty($row['kab_kota'])) {
                $rowErrors['kab_kota'] = 'Kab/Kota wajib diisi';
            } elseif (strlen($row['kab_kota']) > 80) {
                $rowErrors['kab_kota'] = 'Maksimal 80 karakter';
            }

            if (empty($row['provinsi'])) {
                $rowErrors['provinsi'] = 'Provinsi wajib diisi';
            } elseif (strlen($row['provinsi']) > 80) {
                $rowErrors['provinsi'] = 'Maksimal 80 karakter';
            }

            if (!empty($row['email_industri']) && !filter_var($row['email_industri'], FILTER_VALIDATE_EMAIL)) {
                $rowErrors['email_industri'] = 'Format email tidak valid';
            } elseif (strlen($row['email_industri'] ?? '') > 120) {
                $rowErrors['email_industri'] = 'Maksimal 120 karakter';
            }

            if (strlen($row['no_telepon_industri'] ?? '') > 20) {
                $rowErrors['no_telepon_industri'] = 'Maksimal 20 karakter';
            }

            $row['email_industri'] = $row['email_industri'] ?: null;
            $row['no_telepon_industri'] = $row['no_telepon_industri'] ?: null;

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

        session()->put('import_preview', $valid);

        return view('data-industri.import-preview', compact('valid', 'errors'));
    }

    public function store()
    {
        $rows = session()->pull('import_preview');

        if (!$rows || count($rows) === 0) {
            return redirect()->route('data-industri.import.form')
                ->withErrors(['file' => 'Sesi habis. Silakan upload ulang.']);
        }

        $npsn = auth()->user()->npsn;

        $insert = [];
        $now = now();

        foreach ($rows as $row) {
            $insert[] = [
                'npsn' => $npsn,
                'nama_industri' => $row['nama_industri'],
                'bidang_usaha' => $row['bidang_usaha'] ?: null,
                'alamat_industri' => $row['alamat_industri'],
                'kelurahan' => $row['kelurahan'] ?: null,
                'kab_kota' => $row['kab_kota'],
                'provinsi' => $row['provinsi'],
                'email_industri' => $row['email_industri'],
                'no_telepon_industri' => $row['no_telepon_industri'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('data_industri')->insertOrIgnore($insert);

        $count = count($insert);

        return redirect()->route('data-industri.index')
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
