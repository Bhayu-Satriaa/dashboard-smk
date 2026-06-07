<?php

namespace App\Http\Controllers;

use App\Models\GuruMagangIndustri;
use Illuminate\Http\Request;

class GuruMagangIndustriController extends Controller
{
    public function index()
    {
        $data = GuruMagangIndustri::where('npsn', auth()->user()->npsn)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('guru-magang.index', compact('data'));
    }

    public function create()
    {
        return view('guru-magang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_guru' => 'required|string|max:120',
            'nama_perusahaan' => 'required|string|max:150',
            'alamat_perusahaan' => 'required|string',
            'kab_kota_perusahaan' => 'required|string|max:80',
            'provinsi_perusahaan' => 'required|string|max:80',
            'durasi_magang' => 'required|string|max:50',
            'email_perusahaan' => 'nullable|email|max:120',
            'no_telepon_perusahaan' => 'nullable|string|max:20',
        ]);

        $data = new GuruMagangIndustri($validated);
        $data->npsn = auth()->user()->npsn;
        $data->save();

        return redirect('/guru-magang')
            ->with('success', 'Data guru magang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = GuruMagangIndustri::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        return view('guru-magang.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_guru' => 'required|string|max:120',
            'nama_perusahaan' => 'required|string|max:150',
            'alamat_perusahaan' => 'required|string',
            'kab_kota_perusahaan' => 'required|string|max:80',
            'provinsi_perusahaan' => 'required|string|max:80',
            'durasi_magang' => 'required|string|max:50',
            'email_perusahaan' => 'nullable|email|max:120',
            'no_telepon_perusahaan' => 'nullable|string|max:20',
        ]);

        $data = GuruMagangIndustri::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->fill($validated);
        $data->save();

        return redirect('/guru-magang')
            ->with('success', 'Data guru magang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = GuruMagangIndustri::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $data->delete();

        return redirect('/guru-magang')
            ->with('success', 'Data guru magang berhasil dihapus.');
    }
}
