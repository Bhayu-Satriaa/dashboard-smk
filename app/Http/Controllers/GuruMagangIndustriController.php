<?php

namespace App\Http\Controllers;

use App\Models\GuruMagangIndustri;
use App\Support\Berkas;
use Illuminate\Http\Request;

class GuruMagangIndustriController extends Controller
{
    /** Aturan validasi bersama untuk simpan & ubah. */
    private function aturan(): array
    {
        return [
            'nama_guru' => 'required|string|max:120',
            'nama_perusahaan' => 'required|string|max:150',
            'alamat_perusahaan' => 'required|string',
            'kab_kota_perusahaan' => 'required|string|max:80',
            'provinsi_perusahaan' => 'required|string|max:80',
            'durasi_magang' => 'required|string|max:50',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'email_perusahaan' => 'nullable|email|max:120',
            'no_telepon_perusahaan' => 'nullable|string|max:20',
            'surat_tugas' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }

    private function pesanValidasi(): array
    {
        return [
            'tanggal_mulai.required' => 'Tanggal mulai magang wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai magang wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'surat_tugas.mimes' => 'Surat tugas harus PDF atau gambar (jpg/png).',
            'sertifikat.mimes' => 'Sertifikat harus PDF atau gambar (jpg/png).',
        ];
    }

    public function index(Request $request)
    {
        $data = GuruMagangIndustri::where('npsn', auth()->user()->npsn)
                    ->orderByDesc('tanggal_mulai')
                    ->orderByDesc('created_at')
                    ->get();

        return view('guru-magang.index', compact('data'));
    }

    public function create()
    {
        return view('guru-magang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->aturan(), $this->pesanValidasi());

        unset($validated['surat_tugas'], $validated['sertifikat']);
        $validated['surat_tugas'] = Berkas::simpan($request->file('surat_tugas'), 'guru-magang/surat-tugas');
        $validated['sertifikat'] = Berkas::simpan($request->file('sertifikat'), 'guru-magang/sertifikat');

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
        $validated = $request->validate($this->aturan(), $this->pesanValidasi());

        $data = GuruMagangIndustri::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        unset($validated['surat_tugas'], $validated['sertifikat']);

        foreach (['surat_tugas' => 'guru-magang/surat-tugas', 'sertifikat' => 'guru-magang/sertifikat'] as $field => $folder) {
            if ($request->hasFile($field)) {
                Berkas::hapus($data->{$field});
                $validated[$field] = Berkas::simpan($request->file($field), $folder);
            }
        }

        $data->fill($validated);
        $data->save();

        return redirect('/guru-magang')
            ->with('success', 'Data guru magang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = GuruMagangIndustri::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        Berkas::hapus($data->surat_tugas);
        Berkas::hapus($data->sertifikat);
        $data->delete();

        return redirect('/guru-magang')
            ->with('success', 'Data guru magang berhasil dihapus.');
    }
}
