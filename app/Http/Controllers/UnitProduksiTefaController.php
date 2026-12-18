<?php

namespace App\Http\Controllers;

use App\Models\UnitProduksiTefa;
use App\Support\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class UnitProduksiTefaController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;
        $jenisFilter = $request->query('jenis');
        $search = $request->query('search');

        $query = \App\Support\Visibilitas::filter(UnitProduksiTefa::where('npsn', $npsn), 'unit_produksi_tefa', $npsn);

        if (in_array($jenisFilter, ['UP', 'TEFA'], true)) {
            $query->where('jenis', $jenisFilter);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_unit_produksi', 'like', "%{$search}%")
                  ->orWhere('kompetensi_keahlian', 'like', "%{$search}%")
                  ->orWhere('kelompok_produksi', 'like', "%{$search}%");
            });
        }

        $summary = [
            'up' => \App\Support\Visibilitas::filter(UnitProduksiTefa::where('npsn', $npsn), 'unit_produksi_tefa', $npsn)->where('jenis', 'UP')->count(),
            'tefa' => \App\Support\Visibilitas::filter(UnitProduksiTefa::where('npsn', $npsn), 'unit_produksi_tefa', $npsn)->where('jenis', 'TEFA')->count(),
            'total' => \App\Support\Visibilitas::filter(UnitProduksiTefa::where('npsn', $npsn), 'unit_produksi_tefa', $npsn)->count(),
        ];

        $data = $query->orderBy('jenis')->orderBy('nama_unit_produksi')
            ->paginate(15)->appends(['jenis' => $jenisFilter, 'search' => $search]);

        return view('unit-produksi.index', compact('data', 'summary', 'jenisFilter', 'search'));
    }

    public function create()
    {
        return view('unit-produksi.create');
    }

    public function store(Request $request)
    {
        $data = new UnitProduksiTefa($this->validated($request));
        $data->npsn = auth()->user()->npsn;
        if (Schema::hasColumn('unit_produksi_tefa', 'tahun_ajaran')) {
            $data->tahun_ajaran = TahunAjaran::berjalan();
        }
        $data->save();

        return redirect()->route('unit-produksi.index')
            ->with('success', 'Data unit produksi / TEFA berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = UnitProduksiTefa::where('npsn', auth()->user()->npsn)->findOrFail($id);
        return view('unit-produksi.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = UnitProduksiTefa::where('npsn', auth()->user()->npsn)->findOrFail($id);
        $data->update($this->validated($request));

        return redirect()->route('unit-produksi.index')
            ->with('success', 'Data unit produksi / TEFA berhasil diupdate.');
    }

    public function destroy($id)
    {
        UnitProduksiTefa::where('npsn', auth()->user()->npsn)->findOrFail($id)->delete();
        return redirect()->route('unit-produksi.index')
            ->with('success', 'Data unit produksi / TEFA berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'kompetensi_keahlian' => 'nullable|string|max:180',
            'kelompok_produksi' => 'nullable|string|max:120',
            'nama_unit_produksi' => 'required|string|max:180',
            'jenis' => 'required|in:UP,TEFA',
            'tahun' => 'nullable|string|max:10',
            'keterangan' => 'nullable|string',
        ]);
    }
}
