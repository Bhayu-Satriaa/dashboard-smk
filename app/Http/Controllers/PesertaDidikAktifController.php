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

        $query = PesertaDidikAktif::where('npsn', $npsn);

        if ($kompetensiFilter) {
            $query->where('konsentrasi_keahlian', $kompetensiFilter);
        }

        if ($kelasFilter) {
            $query->where('kelas', $kelasFilter);
        }

        $data = $query->orderBy('nama', 'asc')
                    ->paginate(15)
                    ->appends([
                        'konsentrasi' => $kompetensiFilter,
                        'kelas' => $kelasFilter,
                    ]);

        $kompetensiList = PesertaDidikAktif::where('npsn', $npsn)
                        ->distinct()
                        ->pluck('konsentrasi_keahlian')
                        ->filter()
                        ->sort()
                        ->values()
                        ->toArray();

        $kelasList = ['X', 'XI', 'XII'];

        return view('peserta-aktif.index', compact('data', 'kompetensiList', 'kelasList', 'kompetensiFilter', 'kelasFilter'));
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
