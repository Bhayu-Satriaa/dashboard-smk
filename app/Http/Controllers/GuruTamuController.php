<?php

namespace App\Http\Controllers;

use App\Models\GuruTamu;
use Illuminate\Http\Request;

class GuruTamuController extends Controller
{
    public function index()
    {
        $data = GuruTamu::where('npsn', auth()->user()->npsn)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('guru-tamu.index', compact('data'));
    }

    public function create()
    {
        return view('guru-tamu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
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
