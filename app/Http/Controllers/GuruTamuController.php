<?php

namespace App\Http\Controllers;

use App\Models\GuruTamu;
use App\Support\Berkas;
use Illuminate\Http\Request;

class GuruTamuController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_guru_tamu' => 'required|string|max:150',
            'tahun' => 'required|digits:4|integer|min:2000|max:2100',
            'kebutuhan_guru_tamu' => 'required|string',
            'jumlah_guru_tamu' => 'required|integer|min:1',
            'jumlah_capaian_pembelajaran' => 'required|integer|min:0',
            'jumlah_jam_pelajaran' => 'required|integer|min:0',
            'materi_pembahasan' => 'nullable|string|max:2000',
            'dokumentasi' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }

    private function pesanValidasi(): array
    {
        return [
            'dokumentasi.mimes' => 'Dokumentasi harus PDF atau gambar (jpg/png).',
        ];
    }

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
        $validated = $request->validate($this->aturan(), $this->pesanValidasi());

        unset($validated['dokumentasi']);
        $validated['dokumentasi'] = Berkas::simpan($request->file('dokumentasi'), 'guru-tamu/dokumentasi');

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
        $validated = $request->validate($this->aturan(), $this->pesanValidasi());

        $data = GuruTamu::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        unset($validated['dokumentasi']);

        if ($request->hasFile('dokumentasi')) {
            Berkas::hapus($data->dokumentasi);
            $validated['dokumentasi'] = Berkas::simpan($request->file('dokumentasi'), 'guru-tamu/dokumentasi');
        }

        $data->fill($validated);
        $data->save();

        return redirect('/guru-tamu')
            ->with('success', 'Data guru tamu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = GuruTamu::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        Berkas::hapus($data->dokumentasi);
        $data->delete();

        return redirect('/guru-tamu')
            ->with('success', 'Data guru tamu berhasil dihapus.');
    }
}
