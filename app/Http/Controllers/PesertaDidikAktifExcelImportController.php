<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikAktif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PesertaDidikAktifExcelImportController extends Controller
{
    public function showForm()
    {
        return view('peserta-aktif.import-excel');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        $path = $request->file('file')->getPathname();
        $spreadsheet = IOFactory::load($path);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        if (count($rows) < 7) {
            return back()->withErrors(['file' => 'File Excel kosong atau tidak memiliki data siswa.']);
        }

        $npsn = auth()->user()->npsn;
        $validRows = [];
        $errorRows = [];

        for ($i = 6; $i < count($rows); $i++) {
            $row = $rows[$i];
            $rowNumber = $i + 1;

            $no = trim($row[0] ?? '');
            $nama = trim($row[1] ?? '');
            $nisn = trim($row[4] ?? '');
            $rombel = trim($row[42] ?? '');

            if (empty($nama) && empty($nisn)) {
                continue;
            }

            $rowErrors = [];

            if (empty($nama)) {
                $rowErrors[] = 'Nama wajib diisi';
            }

            if (empty($nisn)) {
                $rowErrors[] = 'NISN wajib diisi';
            }

            if (empty($rombel)) {
                $rowErrors[] = 'Rombel wajib diisi';
            }

            $kelas = '';
            $kompetensi = '';

            if (!empty($rombel)) {
                $parts = explode(' ', trim($rombel));
                if (count($parts) >= 2) {
                    $kelas = $parts[0];
                    $kompetensi = $parts[1];
                } else {
                    $rowErrors[] = 'Format rombel tidak valid (contoh: "XII TJKT 3")';
                }
            }

            if (!empty($rowErrors)) {
                $errorRows[] = [
                    'row' => $rowNumber,
                    'data' => [
                        'no' => $no,
                        'nama' => $nama,
                        'nisn' => $nisn,
                        'rombel' => $rombel,
                    ],
                    'errors' => $rowErrors,
                ];
            } else {
                $validRows[] = [
                    'no' => $no,
                    'nama' => $nama,
                    'nisn' => $nisn,
                    'konsentrasi_keahlian' => $kompetensi,
                    'kelas' => $kelas,
                    'rombel' => $rombel,
                ];
            }
        }

        session()->put('import_preview_peserta_aktif', $validRows);

        return view('peserta-aktif.import-excel-preview', compact('validRows', 'errorRows'));
    }

    public function store()
    {
        $rows = session()->pull('import_preview_peserta_aktif');

        if (!$rows || count($rows) === 0) {
            return redirect()->route('peserta-aktif.import-excel.form')
                ->withErrors(['file' => 'Sesi habis. Silakan upload ulang.']);
        }

        $npsn = auth()->user()->npsn;
        $now = now();
        $inserted = 0;

        DB::table('peserta_didik_aktif')
            ->where('npsn', $npsn)
            ->delete();

        $chunks = array_chunk($rows, 100);
        foreach ($chunks as $chunk) {
            $insert = [];
            foreach ($chunk as $row) {
                $insert[] = [
                    'npsn' => $npsn,
                    'nisn' => $row['nisn'],
                    'nama' => $row['nama'],
                    'konsentrasi_keahlian' => $row['konsentrasi_keahlian'],
                    'kelas' => $row['kelas'],
                    'rombel' => $row['rombel'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            DB::table('peserta_didik_aktif')->insert($insert);
            $inserted += count($insert);
        }

        return redirect()->route('peserta-aktif.index')
            ->with('success', "{$inserted} data peserta didik aktif berhasil diimport.");
    }
}
