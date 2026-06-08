<?php

namespace App\Http\Controllers;

use App\Models\AlumniBekerja;
use Illuminate\Http\Request;

class AlumniBekerjaController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;

        $tahunAktif = $request->query('tahun');
        $search = $request->query('search');
        $statusFilter = $request->query('status');
        $keahlianFilter = $request->query('keahlian');
        $umrFilter = $request->query('umr');

        $query = AlumniBekerja::where('npsn', $npsn);

        if ($tahunAktif) {
            $query->where('tahun_lulus', $tahunAktif);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_alumni', 'like', "%{$search}%")
                  ->orWhere('nama_perusahaan', 'like', "%{$search}%")
                  ->orWhere('posisi', 'like', "%{$search}%")
                  ->orWhere('nama_pt', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
            });
        }

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        if ($keahlianFilter === 'ya') {
            $query->where('sesuai_keahlian', true);
        } elseif ($keahlianFilter === 'tidak') {
            $query->where('sesuai_keahlian', false);
        }

        if ($umrFilter === 'ya') {
            $query->where('penghasilan_diatas_umr', true);
        } elseif ($umrFilter === 'tidak') {
            $query->where('penghasilan_diatas_umr', false);
        }

        $data = $query->orderBy('tahun_lulus', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->paginate(15)
                    ->appends(['tahun' => $tahunAktif, 'search' => $search, 'status' => $statusFilter, 'keahlian' => $keahlianFilter, 'umr' => $umrFilter]);

        $querySummary = AlumniBekerja::where('npsn', $npsn);
        if ($tahunAktif) {
            $querySummary->where('tahun_lulus', $tahunAktif);
        }
        if ($search) {
            $querySummary->where(function ($q) use ($search) {
                $q->where('nama_alumni', 'like', "%{$search}%")
                  ->orWhere('nama_perusahaan', 'like', "%{$search}%")
                  ->orWhere('posisi', 'like', "%{$search}%")
                  ->orWhere('nama_pt', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
            });
        }
        if ($statusFilter) {
            $querySummary->where('status', $statusFilter);
        }
        if ($keahlianFilter === 'ya') {
            $querySummary->where('sesuai_keahlian', true);
        } elseif ($keahlianFilter === 'tidak') {
            $querySummary->where('sesuai_keahlian', false);
        }
        if ($umrFilter === 'ya') {
            $querySummary->where('penghasilan_diatas_umr', true);
        } elseif ($umrFilter === 'tidak') {
            $querySummary->where('penghasilan_diatas_umr', false);
        }

        $summary = [
            'total' => (clone $querySummary)->count(),
            'bekerja_cepat' => (clone $querySummary)->where('status', 'bekerja')->where('masa_tunggu_bulan', '<', 3)->count(),
            'sesuai_keahlian' => (clone $querySummary)->where('sesuai_keahlian', true)->count(),
            'penghasilan_umr' => (clone $querySummary)->where('penghasilan_diatas_umr', true)->count(),
            'kuliah' => (clone $querySummary)->where('status', 'kuliah')->count(),
            'wirausaha' => (clone $querySummary)->where('status', 'wirausaha')->count(),
        ];

        $tahunList = AlumniBekerja::where('npsn', $npsn)
                        ->distinct()
                        ->orderBy('tahun_lulus', 'desc')
                        ->pluck('tahun_lulus')
                        ->toArray();

        return view('alumni-bekerja.index', compact('data', 'summary', 'tahunList', 'tahunAktif', 'search', 'statusFilter', 'keahlianFilter', 'umrFilter'));
    }

    public function destroy($id)
    {
        $item = AlumniBekerja::where('npsn', auth()->user()->npsn)
                    ->findOrFail($id);

        $item->delete();

        return redirect()->route('alumni-bekerja.index')
            ->with('success', 'Data alumni berhasil dihapus.');
    }
}
