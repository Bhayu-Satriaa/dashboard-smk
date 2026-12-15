<?php

namespace App\Http\Controllers;

use App\Models\PrestasiSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrestasiSiswaController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;
        $search = trim((string) $request->query('search', ''));
        $tingkat = (string) $request->query('tingkat', '');
        $kategori = (string) $request->query('kategori', '');
        $tahun = (string) $request->query('tahun', '');

        $query = PrestasiSiswa::where('npsn', $npsn);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "%{$search}%")
                    ->orWhere('nama_lomba', 'like', "%{$search}%")
                    ->orWhere('jenis_prestasi', 'like', "%{$search}%")
                    ->orWhere('juara', 'like', "%{$search}%");
            });
        }
        if (isset(PrestasiSiswa::TINGKAT[$tingkat])) {
            $query->where('tingkat_lomba', $tingkat);
        } else {
            $tingkat = '';
        }
        if (isset(PrestasiSiswa::KATEGORI[$kategori])) {
            $query->where('kategori', $kategori);
        } else {
            $kategori = '';
        }
        if (preg_match('/^20\d{2}$/', $tahun)) {
            $query->where('tahun', $tahun);
        } else {
            $tahun = '';
        }

        $data = $query->orderByDesc('tanggal')->orderByDesc('id')->paginate(15)
            ->appends(['search' => $search, 'tingkat' => $tingkat, 'kategori' => $kategori, 'tahun' => $tahun]);

        $summary = [
            'total' => PrestasiSiswa::where('npsn', $npsn)->count(),
            'akademik' => PrestasiSiswa::where('npsn', $npsn)->where('kategori', 'Akademik')->count(),
            'nonakademik' => PrestasiSiswa::where('npsn', $npsn)->where('kategori', 'Non-akademik')->count(),
            'nasional' => PrestasiSiswa::where('npsn', $npsn)->whereIn('tingkat_lomba', ['Nasional', 'Internasional'])->count(),
            'juara1' => PrestasiSiswa::where('npsn', $npsn)->where('juara', 'Juara 1')->count(),
        ];

        $tahunList = PrestasiSiswa::where('npsn', $npsn)->whereNotNull('tahun')
            ->distinct()->orderBy('tahun')->pluck('tahun')->map(fn ($t) => (string) $t)->all();

        $perTingkat = PrestasiSiswa::where('npsn', $npsn)
            ->selectRaw('tingkat_lomba, count(*) as n')
            ->groupBy('tingkat_lomba')
            ->pluck('n', 'tingkat_lomba');

        return view('prestasi.index', compact('data', 'summary', 'perTingkat', 'search', 'tingkat', 'kategori', 'tahun', 'tahunList'));
    }

    public function create()
    {
        return view('prestasi.create');
    }

    public function store(Request $request)
    {
        $data = new PrestasiSiswa($this->validated($request));
        $data->npsn = auth()->user()->npsn;
        $data->save();

        return redirect()->route('prestasi.index')->with('success', 'Prestasi siswa berhasil ditambahkan.');
    }

    public function edit(PrestasiSiswa $prestasi)
    {
        $this->pastikanMilik($prestasi);

        return view('prestasi.edit', compact('prestasi'));
    }

    public function update(Request $request, PrestasiSiswa $prestasi)
    {
        $this->pastikanMilik($prestasi);
        $prestasi->update($this->validated($request));

        return redirect()->route('prestasi.index')->with('success', 'Prestasi siswa berhasil diperbarui.');
    }

    public function destroy(PrestasiSiswa $prestasi)
    {
        $this->pastikanMilik($prestasi);
        $prestasi->delete();

        return redirect()->route('prestasi.index')->with('success', 'Prestasi siswa berhasil dihapus.');
    }

    private function pastikanMilik(PrestasiSiswa $prestasi): void
    {
        abort_if($prestasi->npsn !== auth()->user()->npsn, 404);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'nisn' => 'nullable|string|max:30',
            'kategori' => 'required|in:' . implode(',', array_keys(PrestasiSiswa::KATEGORI)),
            'tingkat_lomba' => 'required|in:' . implode(',', array_keys(PrestasiSiswa::TINGKAT)),
            'juara' => 'required|in:' . implode(',', array_keys(PrestasiSiswa::JUARA)),
            'jenis_prestasi' => 'nullable|string|max:255',
            'nama_lomba' => 'nullable|string|max:255',
            'penyelenggara' => 'nullable|string|max:255',
            'hadiah' => 'nullable|string|max:255',
            'tanggal' => 'nullable|date',
            'tahun' => 'nullable|integer|min:2000|max:2100',
            'keterangan' => 'nullable|string|max:2000',
        ], [
            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'kategori.required' => 'Kategori prestasi wajib dipilih.',
            'tingkat_lomba.required' => 'Tingkat lomba wajib dipilih.',
            'juara.required' => 'Juara wajib dipilih.',
        ]);
    }
}
