<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

        // Rentang tahun lulus untuk alumni & tracer (opsional). Kosong = semua tahun.
        $tahunAlumni = $npsn === [] ? collect() : DB::table('alumni_bekerja')
            ->whereIn('npsn', $npsn)->whereNotNull('tahun_lulus')
            ->distinct()->orderBy('tahun_lulus')->pluck('tahun_lulus')->map(fn ($t) => (string) $t)->values();
        $tahunLulusan = $npsn === [] ? collect() : DB::table('penelusuran_lulusan')
            ->whereIn('npsn', $npsn)->distinct()->orderBy('tahun_lulus')->pluck('tahun_lulus')->map(fn ($t) => (string) $t)->values();
        $semuaTahun = $tahunAlumni->merge($tahunLulusan)->unique()->sort()->values();

        $dari = (string) $request->query('dari', '');
        $sampai = (string) $request->query('sampai', '');
        if ($dari !== '' && !$semuaTahun->contains($dari)) $dari = '';
        if ($sampai !== '' && !$semuaTahun->contains($sampai)) $sampai = '';
        if ($dari !== '' && $sampai !== '' && (int) $dari > (int) $sampai) [$dari, $sampai] = [$sampai, $dari];
        $adaRentang = $dari !== '' || $sampai !== '';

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
        $alumniQuery = DB::table('alumni_bekerja')->whereIn('npsn', $npsn);
        if ($adaRentang) {
            if ($dari !== '') $alumniQuery->where('tahun_lulus', '>=', $dari);
            if ($sampai !== '') $alumniQuery->where('tahun_lulus', '<=', $sampai);
        }
        $alumni = $npsn === [] ? collect() : $alumniQuery->selectRaw('npsn, count(*) as n')->groupBy('npsn')->pluck('n', 'npsn');

        // Total lulusan per sekolah (dari rekap penelusuran) untuk hitung % pengisian tracer.
        $lulusanQuery = DB::table('penelusuran_lulusan')->whereIn('npsn', $npsn);
        if ($adaRentang) {
            if ($dari !== '') $lulusanQuery->where('tahun_lulus', '>=', $dari);
            if ($sampai !== '') $lulusanQuery->where('tahun_lulus', '<=', $sampai);
        }
        $lulusan = $npsn === [] ? collect() : $lulusanQuery
            ->selectRaw('npsn, sum(jumlah_lulusan) as n')
            ->groupBy('npsn')
            ->pluck('n', 'npsn');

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
            'lulusan' => (int) ($lulusan[$s->NPSN] ?? 0),
            'tracer' => ($lulusan[$s->NPSN] ?? 0) > 0
                ? round(min(100, (int) ($alumni[$s->NPSN] ?? 0) / $lulusan[$s->NPSN] * 100), 1)
                : 0,
        ]);

        $ringkasan = [
            'sekolah' => $sekolahList->count(),
            'siswa' => $laporan->sum('siswa'),
            'pkl' => $laporan->sum('pkl'),
            'ptk' => $laporan->sum('ptk'),
            'industri' => $laporan->sum('industri'),
            'mou' => $laporan->sum('mou'),
            'alumni' => $laporan->sum('alumni'),
            'lulusan' => $laporan->sum('lulusan'),
            'prestasi' => 0,
        ];

        // Analytics: sebaran sekolah per kab/kota
        $sebaranKota = $sekolahList
            ->groupBy('KAB_KOTA')
            ->map->count()
            ->sortDesc();

        // Analytics: status alumni agregat (semua sekolah dalam filter)
        $statusAlumni = ['bekerja' => 0, 'kuliah' => 0, 'wirausaha' => 0, 'pengangguran' => 0, 'lain' => 0];
        if ($npsn !== []) {
            $qStatus = DB::table('alumni_bekerja')->whereIn('npsn', $npsn);
            if ($adaRentang) {
                if ($dari !== '') $qStatus->where('tahun_lulus', '>=', $dari);
                if ($sampai !== '') $qStatus->where('tahun_lulus', '<=', $sampai);
            }
            $mentah = $qStatus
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
            $qTren = DB::table('alumni_bekerja')
                ->whereIn('npsn', $npsn)
                ->whereNotNull('tahun_lulus');
            if ($adaRentang) {
                if ($dari !== '') $qTren->where('tahun_lulus', '>=', $dari);
                if ($sampai !== '') $qTren->where('tahun_lulus', '<=', $sampai);
            }
            $trenTahun = $qTren
                ->selectRaw('tahun_lulus, count(*) as n')
                ->groupBy('tahun_lulus')
                ->orderBy('tahun_lulus')
                ->pluck('n', 'tahun_lulus');
        }

        // Analytics: 10 sekolah dengan siswa terbanyak
        $topSekolah = $laporan->where('siswa', '>', 0)->sortByDesc('siswa')->take(10)->values();


        // Prestasi siswa: ditarik dari akun sekolah, direkap per kab/kota
        $prestasiPerKota = collect();
        $totalPrestasi = 0;
        if (Schema::hasTable('prestasi_siswa') && $npsn !== []) {
            $rows = DB::table('prestasi_siswa as p')
                ->join('tabel_sekolah as s', 's.NPSN', '=', 'p.npsn')
                ->whereIn('p.npsn', $npsn)
                ->select('s.KAB_KOTA', 's.STATUS', 'p.kategori', 'p.tingkat_lomba', 'p.juara', 'p.jenis_prestasi')
                ->get();

            $totalPrestasi = $rows->count();

            $prestasiPerKota = $rows->groupBy('KAB_KOTA')->map(function ($items) {
                $status = fn ($v) => strcasecmp((string) $v, 'Negeri') === 0 ? 'negeri' : 'swasta';

                return [
                    'negeri' => $items->filter(fn ($r) => $status($r->STATUS) === 'negeri')->count(),
                    'swasta' => $items->filter(fn ($r) => $status($r->STATUS) === 'swasta')->count(),
                    'akademik' => $items->where('kategori', 'Akademik')->count(),
                    'nonakademik' => $items->where('kategori', 'Non-akademik')->count(),
                    'tingkat' => $items->countBy('tingkat_lomba')->sortDesc()->all(),
                    'juara' => $items->countBy('juara')->sortDesc()->all(),
                    'jenis' => $items->map(fn ($r) => $r->jenis_prestasi ?: 'Lainnya')->countBy()->sortDesc()->all(),
                ];
            })->sortKeys();

            $ringkasan['prestasi'] = $totalPrestasi;
        }

        // Laporan: sekolah yang belum lengkap datanya
        $belumLengkap = [
            'tanpa_siswa' => $laporan->where('siswa', 0)->count(),
            'tanpa_pkl' => $laporan->where('pkl', 0)->count(),
            'tanpa_alumni' => $laporan->where('alumni', 0)->count(),
            'tanpa_mou' => $laporan->where('mou', 0)->count(),
            'tracer' => $laporan->where('tracer', '<', 100)->count(),
            'persen_tracer' => $laporan->count() > 0
                ? round($laporan->where('tracer', '<', 100)->count() / $laporan->count() * 100, 1)
                : 0,
        ];

        return view('super-admin.dashboard', compact(
            'daftarKota', 'kotaFilter', 'ringkasan', 'laporan',
            'sebaranKota', 'statusAlumni', 'trenTahun', 'topSekolah', 'belumLengkap', 'prestasiPerKota',
            'semuaTahun', 'dari', 'sampai', 'adaRentang'
        ));
    }
}
