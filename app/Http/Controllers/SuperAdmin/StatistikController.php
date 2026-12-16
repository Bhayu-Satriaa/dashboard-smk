<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AlumniBekerja;
use App\Models\Sekolah;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function alumni(Request $request, string $npsn)
    {
        $sekolah = Sekolah::findOrFail($npsn);

        $semuaTahun = AlumniBekerja::where('npsn', $npsn)
            ->distinct()
            ->orderBy('tahun_lulus', 'asc')
            ->pluck('tahun_lulus')
            ->map(fn ($t) => (string) $t)
            ->values();

        // Filter rentang tahun lulus: ?dari=2023&sampai=2024
        $dari = (string) $request->query('dari', '');
        $sampai = (string) $request->query('sampai', '');
        if ($dari !== '' && !$semuaTahun->contains($dari)) {
            $dari = '';
        }
        if ($sampai !== '' && !$semuaTahun->contains($sampai)) {
            $sampai = '';
        }
        if ($dari !== '' && $sampai !== '' && (int) $dari > (int) $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $tahunList = $semuaTahun
            ->filter(fn ($t) => ($dari === '' || (int) $t >= (int) $dari) && ($sampai === '' || (int) $t <= (int) $sampai))
            ->values();

        $stats = $this->hitungStatistik($npsn, $tahunList->all());

        $statsPerTahun = [];
        foreach ($tahunList as $tahun) {
            $statsPerTahun[$tahun] = $this->hitungStatistik($npsn, [$tahun]);
        }

        // Daftar responden dalam rentang (untuk sheet Excel "Responden")
        $detail = AlumniBekerja::where('npsn', $npsn)
            ->whereIn('tahun_lulus', $tahunList)
            ->orderBy('tahun_lulus')
            ->orderBy('nama_alumni')
            ->get(['nama_alumni', 'tahun_lulus', 'status', 'nama_perusahaan', 'posisi'])
            ->map(fn ($a) => [
                $a->nama_alumni,
                (string) $a->tahun_lulus,
                $a->status ?: '-',
                $a->nama_perusahaan ?: '-',
                $a->posisi ?: '-',
            ])
            ->values()
            ->all();

        return view('super-admin.statistik.alumni', compact(
            'sekolah', 'stats', 'statsPerTahun', 'tahunList', 'semuaTahun', 'dari', 'sampai', 'detail'
        ));
    }

    /**
     * @param  array<int, string>|null  $tahunList  null = semua tahun
     */
    private function hitungStatistik(string $npsn, ?array $tahunList = null): array
    {
        $query = AlumniBekerja::where('npsn', $npsn);
        if ($tahunList !== null) {
            $query->whereIn('tahun_lulus', $tahunList);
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
