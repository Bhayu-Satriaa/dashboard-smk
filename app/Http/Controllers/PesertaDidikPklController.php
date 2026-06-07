<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikPkl;
use Illuminate\Http\Request;

class PesertaDidikPklController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = $request->query('tahun');

        $query = PesertaDidikPkl::where('npsn', auth()->user()->npsn);

        if ($tahunAktif) {
            $query->where('tahun_pelajaran', $tahunAktif);
        }

        $querySummary = clone $query;

        $statusCounts = $querySummary
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'belum_mulai' => $statusCounts['Belum Mulai'] ?? 0,
            'sedang_berjalan' => $statusCounts['Sedang Berjalan'] ?? 0,
            'selesai' => $statusCounts['Selesai'] ?? 0,
            'total' => (clone $querySummary)->count(),
        ];

        $peserta = $query->orderBy('created_at', 'desc')
                    ->paginate(15)
                    ->appends(['tahun' => $tahunAktif]);

        return view('peserta-pkl.index', compact('peserta', 'summary', 'tahunAktif'));
    }

    public function create()
    {
        return view('peserta-pkl.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peserta' => 'required|string|max:120',
            'kelas' => 'required|string|max:20',
            'konsentrasi_keahlian' => 'required|string|max:180',
            'nama_industri' => 'required|string|max:150',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'tahun_pelajaran' => 'required|integer|min:2023|max:2026',
            'status' => 'required|in:Belum Mulai,Sedang Berjalan,Selesai',
        ]);

        $data = new PesertaDidikPkl($validated);
        $data->npsn = auth()->user()->npsn;
        $data->save();

        return redirect('/peserta-pkl')
            ->with('success', 'Data peserta didik PKL berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = PesertaDidikPkl::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        return view('peserta-pkl.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_peserta' => 'required|string|max:120',
            'kelas' => 'required|string|max:20',
            'konsentrasi_keahlian' => 'required|string|max:180',
            'nama_industri' => 'required|string|max:150',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'tahun_pelajaran' => 'required|integer|min:2023|max:2026',
            'status' => 'required|in:Belum Mulai,Sedang Berjalan,Selesai',
        ]);

        $data = PesertaDidikPkl::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->fill($validated);
        $data->save();

        return redirect('/peserta-pkl')
            ->with('success', 'Data peserta didik PKL berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = PesertaDidikPkl::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->delete();

        return redirect('/peserta-pkl')
            ->with('success', 'Data peserta didik PKL berhasil dihapus.');
    }
}
