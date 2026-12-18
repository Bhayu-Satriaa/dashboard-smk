<?php

namespace App\Http\Controllers;

use App\Models\DataIndustri;
use App\Services\VercelBlobService;
use Illuminate\Http\Request;
use App\Support\TahunAjaran;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class DataIndustriController extends Controller
{
    private ?VercelBlobService $blob;

    public function __construct()
    {
        $this->blob = app(VercelBlobService::class);
    }

    public function index(Request $request)
    {
        $search = $request->query('search');

        $npsn = auth()->user()->npsn;
        $tahunList = Schema::hasColumn('data_industri', 'tahun_ajaran')
            ? \App\Support\Visibilitas::filter(DataIndustri::where('npsn', $npsn), 'data_industri', $npsn)->whereNotNull('tahun_ajaran')
                ->distinct()->orderBy('tahun_ajaran')->pluck('tahun_ajaran')->all()
            : [];
        $tahun = TahunAjaran::normal((string) $request->query('tahun_ajaran', ''))
            ?? ($tahunList !== [] ? $tahunList[count($tahunList) - 1] : TahunAjaran::berjalan());

        $query = \App\Support\Visibilitas::filter(DataIndustri::where('npsn', $npsn), 'data_industri', $npsn);

        if ($tahunList !== []) {
            $query->where('tahun_ajaran', $tahun);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_industri', 'like', "%{$search}%")
                  ->orWhere('bidang_usaha', 'like', "%{$search}%")
                  ->orWhere('alamat_industri', 'like', "%{$search}%")
                  ->orWhere('kelurahan', 'like', "%{$search}%")
                  ->orWhere('kab_kota', 'like', "%{$search}%")
                  ->orWhere('email_industri', 'like', "%{$search}%")
                  ->orWhere('no_telepon_industri', 'like', "%{$search}%");
            });
        }

        $data = $query->orderBy('nama_industri', 'asc')
                    ->paginate(15)
                    ->appends(['search' => $search]);

        $blobAvailable = $this->blob->isAvailable();

        return view('data-industri.index', compact('data', 'blobAvailable', 'search', 'tahun', 'tahunList'));
    }

    public function create()
    {
        return view('data-industri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_industri' => 'required|string|max:150',
            'bidang_usaha' => 'nullable|string|max:150',
            'alamat_industri' => 'required|string',
            'kelurahan' => 'nullable|string|max:80',
            'kab_kota' => 'required|string|max:80',
            'provinsi' => 'required|string|max:80',
            'email_industri' => 'nullable|email|max:120',
            'no_telepon_industri' => 'nullable|string|max:20',
            'website' => 'nullable|url:http,https|max:150',
            'lintang' => 'nullable|string|max:30',
            'bujur' => 'nullable|string|max:30',
            'file_csv' => 'nullable|file|mimes:csv,txt|max:2048',
        ]);

        $data = new DataIndustri($validated);

        if ($request->hasFile('file_csv')) {
            $data->file_csv = $this->storeFile($request->file('file_csv'));
        }

        $data->npsn = auth()->user()->npsn;
        if (Schema::hasColumn('data_industri', 'tahun_ajaran')) {
            $data->tahun_ajaran = TahunAjaran::berjalan();
        }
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
            'bidang_usaha' => 'nullable|string|max:150',
            'alamat_industri' => 'required|string',
            'kelurahan' => 'nullable|string|max:80',
            'kab_kota' => 'required|string|max:80',
            'provinsi' => 'required|string|max:80',
            'email_industri' => 'nullable|email|max:120',
            'no_telepon_industri' => 'nullable|string|max:20',
            'website' => 'nullable|url:http,https|max:150',
            'lintang' => 'nullable|string|max:30',
            'bujur' => 'nullable|string|max:30',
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
