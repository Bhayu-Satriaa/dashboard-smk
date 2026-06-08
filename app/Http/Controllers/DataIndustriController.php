<?php

namespace App\Http\Controllers;

use App\Models\DataIndustri;
use App\Services\VercelBlobService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DataIndustriController extends Controller
{
    private ?VercelBlobService $blob;

    public function __construct()
    {
        $this->blob = app(VercelBlobService::class);
    }

    public function index()
    {
        $data = DataIndustri::where('npsn', auth()->user()->npsn)
                    ->orderBy('created_at', 'desc')
                    ->get();

        $blobAvailable = $this->blob->isAvailable();

        return view('data-industri.index', compact('data', 'blobAvailable'));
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
            $data->file_csv = $this->storeFile($request->file('file_csv'));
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

        $fileUrl = $this->fileUrl($data->file_csv);

        return view('data-industri.edit', compact('data', 'fileUrl'));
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
                $this->deleteFile($data->file_csv);
            }
            $validated['file_csv'] = $this->storeFile($request->file('file_csv'));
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
            $this->deleteFile($data->file_csv);
        }

        $data->delete();

        return redirect('/data-industri')
            ->with('success', 'Data industri berhasil dihapus.');
    }

    private function storeFile($file): string
    {
        if ($this->blob->isAvailable()) {
            return $this->blob->upload('csv', $file);
        }

        return $file->store('csv', 'public');
    }

    private function deleteFile(string $path): void
    {
        if ($this->blob->isAvailable()) {
            $this->blob->delete($path);

            return;
        }

        Storage::disk('public')->delete($path);
    }

    public function fileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if ($this->blob->isAvailable()) {
            return $this->blob->url($path);
        }

        return asset('storage/' . $path);
    }
}
