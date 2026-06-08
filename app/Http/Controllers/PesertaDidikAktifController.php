<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikAktif;
use Illuminate\Http\Request;

class PesertaDidikAktifController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $tahunAktif = $request->query('tahun');

        $query = PesertaDidikAktif::where('npsn', $npsn);

        if ($tahunAktif) {
            $query->where('tahun_ajaran', $tahunAktif);
        }

        $data = $query->orderBy('tahun_ajaran', 'desc')
                    ->paginate(10)
                    ->appends(['tahun' => $tahunAktif]);

        $tahunList = PesertaDidikAktif::where('npsn', $npsn)
                        ->orderBy('tahun_ajaran', 'desc')
                        ->pluck('tahun_ajaran')
                        ->unique()
                        ->values()
                        ->toArray();

        $selectedData = null;
        if ($data->isNotEmpty()) {
            $selectedData = $data->first();
        }

        return view('peserta-aktif.index', compact('data', 'tahunList', 'tahunAktif', 'selectedData'));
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
