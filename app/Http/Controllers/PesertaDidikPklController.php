<?php

namespace App\Http\Controllers;

use App\Models\DataIndustri;
use App\Models\PesertaDidikPkl;
use Illuminate\Validation\Rule;
use App\Support\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PesertaDidikPklController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $konsentrasiFilter = $request->query('konsentrasi');
        $statusFilter = $request->query('status');

        $npsn = auth()->user()->npsn;
        $tahunAjaranList = Schema::hasColumn('peserta_didik_pkl', 'tahun_ajaran')
            ? \App\Support\Visibilitas::filter(PesertaDidikPkl::where('npsn', $npsn), 'peserta_didik_pkl', $npsn)->whereNotNull('tahun_ajaran')
                ->distinct()->orderBy('tahun_ajaran')->pluck('tahun_ajaran')->all()
            : [];
        $tahunAjaran = TahunAjaran::normal((string) $request->query('tahun_ajaran', ''))
            ?? ($tahunAjaranList !== [] ? $tahunAjaranList[count($tahunAjaranList) - 1] : TahunAjaran::berjalan());

        $query = \App\Support\Visibilitas::filter(PesertaDidikPkl::where('npsn', $npsn), 'peserta_didik_pkl', $npsn);

        if ($tahunAjaranList !== []) {
            $query->where('tahun_ajaran', $tahunAjaran);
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

        // count() harus dijalankan SEBELUM selectRaw+groupBy, kalau tidak
        // hasilnya cuma jumlah baris grup pertama (bukan total keseluruhan).
        $total = (clone $query)->count();

        $statusCounts = (clone $query)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'belum_mulai' => $statusCounts['Belum Mulai'] ?? 0,
            'sedang_berjalan' => $statusCounts['Sedang Berjalan'] ?? 0,
            'selesai' => $statusCounts['Selesai'] ?? 0,
            'total' => $total,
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
                        'tahun_ajaran' => $tahunAjaran,
                        'search' => $search,
                        'konsentrasi' => $konsentrasiFilter,
                        'status' => $statusFilter,
                    ]);

        // Tautan ke detail siswa: PKL tidak menyimpan NISN, cocokkan lewat nama.
        $siswaMap = \App\Models\PesertaDidikAktif::where('npsn', $npsn)
            ->whereIn('nama', $peserta->pluck('nama_peserta')->filter()->unique()->all())
            ->pluck('id', 'nama')
            ->all();

        return view('peserta-pkl.index', compact('peserta', 'summary', 'siswaMap', 'search', 'konsentrasiFilter', 'statusFilter', 'konsentrasiList', 'tahunAjaran', 'tahunAjaranList'));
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
            'data_industri_id' => ['required', Rule::exists('data_industri', 'id')->where('npsn', auth()->user()->npsn)],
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
        if (Schema::hasColumn('peserta_didik_pkl', 'tahun_ajaran')) {
            $data->tahun_ajaran = TahunAjaran::berjalan();
        }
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
            'data_industri_id' => ['required', Rule::exists('data_industri', 'id')->where('npsn', auth()->user()->npsn)],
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

    public function bulkUpdate(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
            'status' => 'required|in:Belum Mulai,Sedang Berjalan,Selesai',
        ]);

        $updated = PesertaDidikPkl::where('npsn', $npsn)
            ->whereIn('id', array_unique($validated['ids']))
            ->update(['status' => $validated['status']]);

        if ($updated === 0) {
            return back()->withErrors(['bulk' => 'Data PKL terpilih tidak ditemukan.']);
        }

        return back()->with('success', "{$updated} data peserta PKL: status diubah ke {$validated['status']}.");
    }
}
