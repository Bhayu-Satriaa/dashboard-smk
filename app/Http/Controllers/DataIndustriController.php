<?php

namespace App\Http\Controllers;

use App\Models\DataIndustri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DataIndustriController extends Controller
{
    public function index()
    {
        $data = DataIndustri::where('npsn', auth()->user()->npsn)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('data-industri.index', compact('data'));
    }

    public function create()
    {
        return view('data-industri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_industri' => 'required|string|max:150',
            'alamat_industri' => 'required|string',
            'kab_kota' => 'required|string|max:80',
            'provinsi' => 'required|string|max:80',
            'email_industri' => 'nullable|email|max:120',
            'no_telepon_industri' => 'nullable|string|max:20',
            'file_csv' => 'nullable|file|mimes:csv,txt|max:2048',
        ]);

        $data = new DataIndustri($validated);

        if ($request->hasFile('file_csv')) {
            $data->file_csv = $request->file('file_csv')->store('csv', 'public');
        }

        $data->npsn = auth()->user()->npsn;
        $data->save();

        return redirect('/data-industri')
            ->with('success', 'Data industri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = DataIndustri::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        return view('data-industri.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_industri' => 'required|string|max:150',
            'alamat_industri' => 'required|string',
            'kab_kota' => 'required|string|max:80',
            'provinsi' => 'required|string|max:80',
            'email_industri' => 'nullable|email|max:120',
            'no_telepon_industri' => 'nullable|string|max:20',
            'file_csv' => 'nullable|file|mimes:csv,txt|max:2048',
        ]);

        $data = DataIndustri::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        if ($request->hasFile('file_csv')) {
            if ($data->file_csv) {
                Storage::disk('public')->delete($data->file_csv);
            }
            $validated['file_csv'] = $request->file('file_csv')->store('csv', 'public');
        }

        $data->fill($validated);
        $data->save();

        return redirect('/data-industri')
            ->with('success', 'Data industri berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = DataIndustri::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        if ($data->file_csv) {
            Storage::disk('public')->delete($data->file_csv);
        }

        $data->delete();

        return redirect('/data-industri')
            ->with('success', 'Data industri berhasil dihapus.');
    }
}
