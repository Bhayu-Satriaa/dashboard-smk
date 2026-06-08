<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikKeseluruhan;
use Illuminate\Http\Request;

class PesertaDidikKeseluruhanController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $tahunAktif = $request->query('tahun');

        $query = PesertaDidikKeseluruhan::where('npsn', $npsn);

        if ($tahunAktif) {
            $query->where('tahun_ajaran', $tahunAktif);
        }

        $data = $query->orderBy('tahun_ajaran', 'desc')
                    ->paginate(10)
                    ->appends(['tahun' => $tahunAktif]);

        $tahunList = PesertaDidikKeseluruhan::where('npsn', $npsn)
                        ->orderBy('tahun_ajaran', 'desc')
                        ->pluck('tahun_ajaran')
                        ->unique()
                        ->values()
                        ->toArray();

        $selectedData = null;
        if ($data->isNotEmpty()) {
            $selectedData = $data->first();
        }

        return view('peserta-keseluruhan.index', compact('data', 'tahunList', 'tahunAktif', 'selectedData'));
    }

    public function destroy($id)
    {
        $item = PesertaDidikKeseluruhan::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $item->delete();

        return redirect()->route('peserta-keseluruhan.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
