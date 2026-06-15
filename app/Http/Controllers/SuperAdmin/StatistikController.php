<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AlumniBekerja;
use App\Models\Sekolah;

class StatistikController extends Controller
{
    public function alumni(string $npsn)
    {
        $sekolah = Sekolah::findOrFail($npsn);

        $tahunList = AlumniBekerja::where('npsn', $npsn)
            ->distinct()
            ->orderBy('tahun_lulus', 'desc')
            ->pluck('tahun_lulus');

        $stats = $this->hitungStatistik($npsn);

        $statsPerTahun = [];
        foreach ($tahunList as $tahun) {
            $statsPerTahun[$tahun] = $this->hitungStatistik($npsn, $tahun);
        }

        return view('super-admin.statistik.alumni', compact('sekolah', 'stats', 'statsPerTahun', 'tahunList'));
    }

    private function hitungStatistik(string $npsn, ?string $tahun = null): array
    {
        $query = AlumniBekerja::where('npsn', $npsn);
        if ($tahun) {
            $query->where('tahun_lulus', $tahun);
        }

        $total = (clone $query)->count();

        if ($total === 0) {
            return [
                'total' => 0,
                'bekerja' => 0,
                'kuliah' => 0,
                'wirausaha' => 0,
                'pengangguran' => 0,
                'persen_bekerja' => 0,
                'persen_kuliah' => 0,
                'persen_wirausaha' => 0,
                'persen_pengangguran' => 0,
            ];
        }

        $bekerja = (clone $query)->whereIn('status', [
            'Bekerja',
            'Melanjutkan Studi sambil Bekerja',
        ])->count();

        $kuliah = (clone $query)->whereIn('status', [
            'Melanjutkan Studi',
            'Melanjutkan Studi sambil Bekerja',
            'Melanjutkan Studi sambil Wirausaha',
        ])->count();

        $wirausaha = (clone $query)->whereIn('status', [
            'Wirausaha',
            'Melanjutkan Studi sambil Wirausaha',
        ])->count();

        $pengangguran = (clone $query)->where('status', 'Pengangguran')->count();

        return [
            'total' => $total,
            'bekerja' => $bekerja,
            'kuliah' => $kuliah,
            'wirausaha' => $wirausaha,
            'pengangguran' => $pengangguran,
            'persen_bekerja' => round($bekerja / $total * 100, 1),
            'persen_kuliah' => round($kuliah / $total * 100, 1),
            'persen_wirausaha' => round($wirausaha / $total * 100, 1),
            'persen_pengangguran' => round($pengangguran / $total * 100, 1),
        ];
    }
}
