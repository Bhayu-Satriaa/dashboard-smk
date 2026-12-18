<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikBerhenti;
use Illuminate\Http\Request;

class PesertaDidikBerhentiController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;
        $tahunAktif = $request->query('tahun');

        $query = \App\Support\Visibilitas::filter(PesertaDidikBerhenti::where('npsn', $npsn), 'peserta_didik_berhenti', $npsn);

        if ($tahunAktif) {
            $query->where('tahun_ajaran', $tahunAktif);
        }

        $querySummary = clone $query;

        $statusCounts = $querySummary
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'berhenti' => $statusCounts['Berhenti'] ?? 0,
            'keluar' => $statusCounts['Keluar'] ?? 0,
            'pindah' => $statusCounts['Pindah'] ?? 0,
            'total' => (clone $querySummary)->count(),
        ];

        $tahunList = \App\Support\Visibilitas::filter(PesertaDidikBerhenti::where('npsn', $npsn), 'peserta_didik_berhenti', $npsn)
                        ->selectRaw('DISTINCT tahun_ajaran')
                        ->orderBy('tahun_ajaran', 'asc')
                        ->pluck('tahun_ajaran');

        $data = $query->orderBy('tahun_ajaran', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->paginate(15)
                    ->appends(['tahun' => $tahunAktif]);

        return view('peserta-berhenti.index', compact('data', 'summary', 'tahunList', 'tahunAktif'));
    }

    public function create()
    {
        return view('peserta-berhenti.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peserta' => 'required|string|max:120',
            'kelas' => 'required|string|max:20',
            'konsentrasi_keahlian' => 'required|string|max:180',
            'alasan' => 'required|string',
            'tahun_ajaran' => 'required|integer|min:2023|max:2026',
            'status' => 'required|in:Berhenti,Keluar,Pindah',
        ]);

        $data = new PesertaDidikBerhenti($validated);
        $data->npsn = auth()->user()->npsn;
        $data->save();

        return redirect('/peserta-berhenti')
            ->with('success', 'Data peserta didik berhenti berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = PesertaDidikBerhenti::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        return view('peserta-berhenti.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_peserta' => 'required|string|max:120',
            'kelas' => 'required|string|max:20',
            'konsentrasi_keahlian' => 'required|string|max:180',
            'alasan' => 'required|string',
            'tahun_ajaran' => 'required|integer|min:2023|max:2026',
            'status' => 'required|in:Berhenti,Keluar,Pindah',
        ]);

        $data = PesertaDidikBerhenti::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->fill($validated);
        $data->save();

        return redirect('/peserta-berhenti')
            ->with('success', 'Data peserta didik berhenti berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = PesertaDidikBerhenti::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->delete();

        return redirect('/peserta-berhenti')
            ->with('success', 'Data peserta didik berhenti berhasil dihapus.');
    }
}
