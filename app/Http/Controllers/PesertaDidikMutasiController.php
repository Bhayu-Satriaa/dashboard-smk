<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidikMutasi;
use Illuminate\Http\Request;

class PesertaDidikMutasiController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;
        $tahunAktif = $request->query('tahun');
        $jenisFilter = $request->query('jenis');

        $query = \App\Support\Visibilitas::filter(PesertaDidikMutasi::where('npsn', $npsn), 'peserta_didik_mutasi', $npsn);

        if ($tahunAktif) {
            $query->where('tahun_ajaran', $tahunAktif);
        }
        if (in_array($jenisFilter, ['Masuk', 'Keluar'], true)) {
            $query->where('jenis_mutasi', $jenisFilter);
        }

        $summaryQuery = \App\Support\Visibilitas::filter(PesertaDidikMutasi::where('npsn', $npsn), 'peserta_didik_mutasi', $npsn);
        if ($tahunAktif) {
            $summaryQuery->where('tahun_ajaran', $tahunAktif);
        }
        $counts = (clone $summaryQuery)->selectRaw('jenis_mutasi, count(*) as total')
            ->groupBy('jenis_mutasi')->pluck('total', 'jenis_mutasi');

        $summary = [
            'masuk' => $counts['Masuk'] ?? 0,
            'keluar' => $counts['Keluar'] ?? 0,
            'total' => (clone $summaryQuery)->count(),
        ];

        $tahunList = \App\Support\Visibilitas::filter(PesertaDidikMutasi::where('npsn', $npsn), 'peserta_didik_mutasi', $npsn)
            ->selectRaw('DISTINCT tahun_ajaran')->orderBy('tahun_ajaran', 'asc')
            ->pluck('tahun_ajaran');

        $data = $query->orderBy('tanggal_mutasi', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->appends(['tahun' => $tahunAktif, 'jenis' => $jenisFilter]);

        return view('peserta-mutasi.index', compact('data', 'summary', 'tahunList', 'tahunAktif', 'jenisFilter'));
    }

    public function create()
    {
        return view('peserta-mutasi.create');
    }

    public function store(Request $request)
    {
        $data = new PesertaDidikMutasi($this->validated($request));
        $data->npsn = auth()->user()->npsn;
        $data->save();

        return redirect()->route('peserta-mutasi.index')
            ->with('success', 'Data mutasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = PesertaDidikMutasi::where('npsn', auth()->user()->npsn)->findOrFail($id);
        return view('peserta-mutasi.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = PesertaDidikMutasi::where('npsn', auth()->user()->npsn)->findOrFail($id);
        $data->update($this->validated($request));

        return redirect()->route('peserta-mutasi.index')
            ->with('success', 'Data mutasi berhasil diupdate.');
    }

    public function destroy($id)
    {
        PesertaDidikMutasi::where('npsn', auth()->user()->npsn)->findOrFail($id)->delete();
        return redirect()->route('peserta-mutasi.index')
            ->with('success', 'Data mutasi berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nisn' => 'nullable|string|max:20',
            'nama_peserta' => 'required|string|max:120',
            'kelas' => 'required|string|max:20',
            'konsentrasi_keahlian' => 'nullable|string|max:180',
            'jenis_mutasi' => 'required|in:Masuk,Keluar',
            'tanggal_mutasi' => 'nullable|date',
            'alasan' => 'nullable|string',
            'sekolah_asal_tujuan' => 'nullable|string|max:180',
            'tahun_ajaran' => 'nullable|string|max:10',
        ]);
    }
}
