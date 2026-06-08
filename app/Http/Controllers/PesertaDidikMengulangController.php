<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikMengulang;
use Illuminate\Http\Request;

class PesertaDidikMengulangController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $tahunAktif = $request->query('tahun');

        $query = PesertaDidikMengulang::where('npsn', $npsn);

        if ($tahunAktif) {
            $query->where('tahun_ajaran', $tahunAktif);
        }

        $data = $query->orderBy('tahun_ajaran', 'desc')
                    ->paginate(10)
                    ->appends(['tahun' => $tahunAktif]);

        $tahunList = PesertaDidikMengulang::where('npsn', $npsn)
                        ->orderBy('tahun_ajaran', 'desc')
                        ->pluck('tahun_ajaran')
                        ->unique()
                        ->values()
                        ->toArray();

        $selectedData = null;
        if ($data->isNotEmpty()) {
            $selectedData = $data->first();
        }

        return view('peserta-mengulang.index', compact('data', 'tahunList', 'tahunAktif', 'selectedData'));
    }

    public function destroy($id)
    {
        $item = PesertaDidikMengulang::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $item->delete();

        return redirect()->route('peserta-mengulang.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
