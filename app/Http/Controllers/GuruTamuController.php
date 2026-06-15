<?php

namespace App\Http\Controllers;

use App\Models\GuruTamu;
use Illuminate\Http\Request;

class GuruTamuController extends Controller
{
    public function index(Request $request)
    {
        $query = GuruTamu::where('npsn', auth()->user()->npsn);

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $data = $query->orderBy('tahun', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->get();

        $tahunList = GuruTamu::where('npsn', auth()->user()->npsn)
                    ->selectRaw('DISTINCT tahun')
                    ->orderBy('tahun', 'desc')
                    ->pluck('tahun');

        return view('guru-tamu.index', compact('data', 'tahunList'));
    }

    public function create()
    {
        return view('guru-tamu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_guru_tamu' => 'required|string|max:150',
            'tahun' => 'required|digits:4|integer|min:2000|max:2100',
            'kebutuhan_guru_tamu' => 'required|string',
            'jumlah_guru_tamu' => 'required|integer|min:1',
            'jumlah_capaian_pembelajaran' => 'required|integer|min:0',
            'jumlah_jam_pelajaran' => 'required|integer|min:0',
        ]);

        $data = new GuruTamu($validated);
        $data->npsn = auth()->user()->npsn;
        $data->save();

        return redirect('/guru-tamu')
            ->with('success', 'Data guru tamu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = GuruTamu::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        return view('guru-tamu.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_guru_tamu' => 'required|string|max:150',
            'tahun' => 'required|digits:4|integer|min:2000|max:2100',
            'kebutuhan_guru_tamu' => 'required|string',
            'jumlah_guru_tamu' => 'required|integer|min:1',
            'jumlah_capaian_pembelajaran' => 'required|integer|min:0',
            'jumlah_jam_pelajaran' => 'required|integer|min:0',
        ]);

        $data = GuruTamu::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->fill($validated);
        $data->save();

        return redirect('/guru-tamu')
            ->with('success', 'Data guru tamu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = GuruTamu::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->delete();

        return redirect('/guru-tamu')
            ->with('success', 'Data guru tamu berhasil dihapus.');
    }
}
