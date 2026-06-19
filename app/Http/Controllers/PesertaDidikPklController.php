<?php

namespace App\Http\Controllers;

use App\Models\DataIndustri;
use App\Models\PesertaDidikPkl;
use Illuminate\Http\Request;

class PesertaDidikPklController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = $request->query('tahun');
        $search = $request->query('search');
        $konsentrasiFilter = $request->query('konsentrasi');
        $statusFilter = $request->query('status');

        $query = PesertaDidikPkl::where('npsn', auth()->user()->npsn);

        if ($tahunAktif) {
            $query->where('tahun_pelajaran', $tahunAktif);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_peserta', 'like', "%{$search}%")
                  ->orWhere('nama_industri', 'like', "%{$search}%")
                  ->orWhere('nama_pembimbing_1', 'like', "%{$search}%");
            });
        }

        if ($konsentrasiFilter) {
            $query->where('konsentrasi_keahlian', $konsentrasiFilter);
        }

        if ($statusFilter) {
            $query->where('status', $statusFilter);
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

        $konsentrasiList = PesertaDidikPkl::where('npsn', auth()->user()->npsn)
                            ->distinct()
                            ->pluck('konsentrasi_keahlian')
                            ->filter()
                            ->sort()
                            ->values()
                            ->toArray();

        $peserta = $query->with('dataIndustri')
                    ->orderBy('created_at', 'desc')
                    ->paginate(15)
                    ->appends([
                        'tahun' => $tahunAktif,
                        'search' => $search,
                        'konsentrasi' => $konsentrasiFilter,
                        'status' => $statusFilter,
                    ]);

        return view('peserta-pkl.index', compact('peserta', 'summary', 'tahunAktif', 'search', 'konsentrasiFilter', 'statusFilter', 'konsentrasiList'));
    }

    public function create()
    {
        $industriList = DataIndustri::where('npsn', auth()->user()->npsn)
                            ->orderBy('nama_industri')
                            ->get();

        return view('peserta-pkl.create', compact('industriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peserta' => 'required|string|max:120',
            'kelas' => 'required|string|max:20',
            'konsentrasi_keahlian' => 'required|string|max:180',
            'data_industri_id' => 'required|exists:data_industri,id',
            'nama_pembimbing_1' => 'nullable|string|max:120',
            'nama_pembimbing_2' => 'nullable|string|max:120',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'tahun_pelajaran' => 'required|integer|min:2023|max:2026',
            'status' => 'required|in:Belum Mulai,Sedang Berjalan,Selesai',
        ]);

        $industri = DataIndustri::where('npsn', auth()->user()->npsn)
                        ->findOrFail($validated['data_industri_id']);

        $data = new PesertaDidikPkl($validated);
        $data->npsn = auth()->user()->npsn;
        $data->nama_industri = $industri->nama_industri;
        $data->save();

        return redirect('/peserta-pkl')
            ->with('success', 'Data peserta didik PKL berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = PesertaDidikPkl::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $industriList = DataIndustri::where('npsn', auth()->user()->npsn)
                            ->orderBy('nama_industri')
                            ->get();

        return view('peserta-pkl.edit', compact('data', 'industriList'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_peserta' => 'required|string|max:120',
            'kelas' => 'required|string|max:20',
            'konsentrasi_keahlian' => 'required|string|max:180',
            'data_industri_id' => 'required|exists:data_industri,id',
            'nama_pembimbing_1' => 'nullable|string|max:120',
            'nama_pembimbing_2' => 'nullable|string|max:120',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'tahun_pelajaran' => 'required|integer|min:2023|max:2026',
            'status' => 'required|in:Belum Mulai,Sedang Berjalan,Selesai',
        ]);

        $industri = DataIndustri::where('npsn', auth()->user()->npsn)
                        ->findOrFail($validated['data_industri_id']);

        $data = PesertaDidikPkl::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->fill($validated);
        $data->nama_industri = $industri->nama_industri;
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
