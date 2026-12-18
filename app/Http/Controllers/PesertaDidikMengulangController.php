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

        $query = \App\Support\Visibilitas::filter(PesertaDidikMengulang::where('npsn', $npsn), 'peserta_didik_mengulang', $npsn);

        if ($tahunAktif) {
            $query->where('tahun_ajaran', $tahunAktif);
        }

        $querySummary = clone $query;

        $statusCounts = $querySummary
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'mengulang' => $statusCounts['Mengulang'] ?? 0,
            'lulus' => $statusCounts['Lulus'] ?? 0,
            'total' => (clone $querySummary)->count(),
        ];

        $tahunList = \App\Support\Visibilitas::filter(PesertaDidikMengulang::where('npsn', $npsn), 'peserta_didik_mengulang', $npsn)
                        ->selectRaw('DISTINCT tahun_ajaran')
                        ->orderBy('tahun_ajaran', 'asc')
                        ->pluck('tahun_ajaran');

        $data = $query->orderBy('tahun_ajaran', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->paginate(15)
                    ->appends(['tahun' => $tahunAktif]);

        return view('peserta-mengulang.index', compact('data', 'summary', 'tahunList', 'tahunAktif'));
    }

    public function create()
    {
        return view('peserta-mengulang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peserta' => 'required|string|max:120',
            'kelas' => 'required|string|max:20',
            'konsentrasi_keahlian' => 'required|string|max:180',
            'alasan' => 'required|string',
            'tahun_ajaran' => 'required|integer|min:2023|max:2026',
            'status' => 'required|in:Mengulang,Lulus',
        ]);

        $data = new PesertaDidikMengulang($validated);
        $data->npsn = auth()->user()->npsn;
        $data->save();

        return redirect('/peserta-mengulang')
            ->with('success', 'Data peserta didik mengulang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = PesertaDidikMengulang::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        return view('peserta-mengulang.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_peserta' => 'required|string|max:120',
            'kelas' => 'required|string|max:20',
            'konsentrasi_keahlian' => 'required|string|max:180',
            'alasan' => 'required|string',
            'tahun_ajaran' => 'required|integer|min:2023|max:2026',
            'status' => 'required|in:Mengulang,Lulus',
        ]);

        $data = PesertaDidikMengulang::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->fill($validated);
        $data->save();

        return redirect('/peserta-mengulang')
            ->with('success', 'Data peserta didik mengulang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = PesertaDidikMengulang::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->delete();

        return redirect('/peserta-mengulang')
            ->with('success', 'Data peserta didik mengulang berhasil dihapus.');
    }
}
