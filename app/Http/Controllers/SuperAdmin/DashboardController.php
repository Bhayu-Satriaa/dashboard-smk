<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $kotaFilter = $request->query('kota');

        $daftarKota = Sekolah::distinct()
            ->whereNotNull('KAB_KOTA')
            ->orderBy('KAB_KOTA')
            ->pluck('KAB_KOTA');

        $query = Sekolah::query();
        if ($kotaFilter) {
            $query->where('KAB_KOTA', $kotaFilter);
        }
        $sekolahList = $query->orderBy('NAMA_SEKOLAH')->get();
        $npsn = $sekolahList->pluck('NPSN')->all();

        // Hitung jumlah baris per NPSN untuk tiap tabel (1 query per tabel, bukan per sekolah)
        $hitung = function (string $table) use ($npsn) {
            if ($npsn === []) {
                return collect();
            }

            return DB::table($table)
                ->whereIn('npsn', $npsn)
                ->selectRaw('npsn, count(*) as n')
                ->groupBy('npsn')
                ->pluck('n', 'npsn');
        };

        $siswa = $hitung('peserta_didik_aktif');
        $pkl = $hitung('peserta_didik_pkl');
        $ptk = $hitung('dapodik_ptk');
        $industri = $hitung('data_industri');
        $mou = $hitung('mou_kerjasama');
        $alumni = $hitung('alumni_bekerja');

        $laporan = $sekolahList->map(fn ($s) => [
            'npsn' => $s->NPSN,
            'nama' => $s->NAMA_SEKOLAH,
            'kota' => $s->KAB_KOTA,
            'status' => $s->STATUS,
            'siswa' => (int) ($siswa[$s->NPSN] ?? 0),
            'pkl' => (int) ($pkl[$s->NPSN] ?? 0),
            'ptk' => (int) ($ptk[$s->NPSN] ?? 0),
            'industri' => (int) ($industri[$s->NPSN] ?? 0),
            'mou' => (int) ($mou[$s->NPSN] ?? 0),
            'alumni' => (int) ($alumni[$s->NPSN] ?? 0),
        ]);

        $ringkasan = [
            'sekolah' => $sekolahList->count(),
            'siswa' => $laporan->sum('siswa'),
            'pkl' => $laporan->sum('pkl'),
            'ptk' => $laporan->sum('ptk'),
            'industri' => $laporan->sum('industri'),
            'mou' => $laporan->sum('mou'),
            'alumni' => $laporan->sum('alumni'),
        ];

        // Analytics: sebaran sekolah per kab/kota
        $sebaranKota = $sekolahList
            ->groupBy('KAB_KOTA')
            ->map->count()
            ->sortDesc();

        // Analytics: status alumni agregat (semua sekolah dalam filter)
        $statusAlumni = ['bekerja' => 0, 'kuliah' => 0, 'wirausaha' => 0, 'pengangguran' => 0, 'lain' => 0];
        if ($npsn !== []) {
            $mentah = DB::table('alumni_bekerja')
                ->whereIn('npsn', $npsn)
                ->selectRaw('status, count(*) as n')
                ->groupBy('status')
                ->pluck('n', 'status');

            foreach ($mentah as $status => $n) {
                $status = (string) $status;
                if (in_array($status, ['Bekerja', 'Melanjutkan Studi sambil Bekerja'], true)) {
                    $statusAlumni['bekerja'] += $n;
                } elseif (in_array($status, ['Melanjutkan Studi', 'Melanjutkan Studi sambil Wirausaha'], true)) {
                    $statusAlumni['kuliah'] += $n;
                } elseif ($status === 'Wirausaha') {
                    $statusAlumni['wirausaha'] += $n;
                } elseif ($status === 'Pengangguran') {
                    $statusAlumni['pengangguran'] += $n;
                } else {
                    $statusAlumni['lain'] += $n;
                }
            }
        }

        // Analytics: tren responden per tahun lulus (urut 2023 -> 2026)
        $trenTahun = collect();
        if ($npsn !== []) {
            $trenTahun = DB::table('alumni_bekerja')
                ->whereIn('npsn', $npsn)
                ->whereNotNull('tahun_lulus')
                ->selectRaw('tahun_lulus, count(*) as n')
                ->groupBy('tahun_lulus')
                ->orderBy('tahun_lulus')
                ->pluck('n', 'tahun_lulus');
        }

        // Analytics: 10 sekolah dengan siswa terbanyak
        $topSekolah = $laporan->sortByDesc('siswa')->take(10)->values();

        // Laporan: sekolah yang belum lengkap datanya
        $belumLengkap = [
            'tanpa_siswa' => $laporan->where('siswa', 0)->count(),
            'tanpa_pkl' => $laporan->where('pkl', 0)->count(),
            'tanpa_alumni' => $laporan->where('alumni', 0)->count(),
            'tanpa_mou' => $laporan->where('mou', 0)->count(),
        ];

        return view('super-admin.dashboard', compact(
            'daftarKota', 'kotaFilter', 'ringkasan', 'laporan',
            'sebaranKota', 'statusAlumni', 'trenTahun', 'topSekolah', 'belumLengkap'
        ));
    }
}
