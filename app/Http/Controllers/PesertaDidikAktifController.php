<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikAktif;
use Illuminate\Http\Request;

class PesertaDidikAktifController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $kompetensiFilter = $request->query('konsentrasi');
        $kelasFilter = $request->query('kelas');
        $search = $request->query('search');
        $sortField = $request->query('sort', 'nama');
        $sortDir = $request->query('dir', 'asc');

        $allowedSorts = ['nama', 'nisn', 'nipd', 'kelas', 'konsentrasi_keahlian', 'jk', 'agama'];
        if (!in_array($sortField, $allowedSorts)) {
            $sortField = 'nama';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'asc';
        }

        $query = PesertaDidikAktif::where('npsn', $npsn);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhere('nipd', 'like', "%{$search}%");
            });
        }

        if ($kompetensiFilter) {
            $query->where('konsentrasi_keahlian', $kompetensiFilter);
        }

        if ($kelasFilter) {
            $query->where('kelas', $kelasFilter);
        }

        $data = $query->orderBy($sortField, $sortDir)
                    ->paginate(15)
                    ->appends([
                        'search' => $search,
                        'konsentrasi' => $kompetensiFilter,
                        'kelas' => $kelasFilter,
                        'sort' => $sortField,
                        'dir' => $sortDir,
                    ]);

        $kompetensiList = PesertaDidikAktif::where('npsn', $npsn)
                        ->distinct()
                        ->pluck('konsentrasi_keahlian')
                        ->filter()
                        ->sort()
                        ->values()
                        ->toArray();

        $kelasList = ['X', 'XI', 'XII'];

        $totalSiswa = PesertaDidikAktif::where('npsn', $npsn)->count();
        $totalLaki = PesertaDidikAktif::where('npsn', $npsn)->where('jk', 'L')->count();
        $totalPerempuan = PesertaDidikAktif::where('npsn', $npsn)->where('jk', 'P')->count();
        $totalKelasX = PesertaDidikAktif::where('npsn', $npsn)->where('kelas', 'X')->count();
        $totalKelasXI = PesertaDidikAktif::where('npsn', $npsn)->where('kelas', 'XI')->count();
        $totalKelasXII = PesertaDidikAktif::where('npsn', $npsn)->where('kelas', 'XII')->count();

        $stats = compact('totalSiswa', 'totalLaki', 'totalPerempuan', 'totalKelasX', 'totalKelasXI', 'totalKelasXII');

        return view('peserta-aktif.index', compact('data', 'kompetensiList', 'kelasList', 'kompetensiFilter', 'kelasFilter', 'search', 'sortField', 'sortDir', 'stats'));
    }

    public function destroy($id)
    {
        $item = PesertaDidikAktif::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $item->delete();

        return redirect()->route('peserta-aktif.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
