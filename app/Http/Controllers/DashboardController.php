<?php

namespace App\Http\Controllers;

use App\Models\AlumniBekerja;
use App\Models\DataIndustri;
use App\Models\GuruMagangIndustri;
use App\Models\GuruTamu;
use App\Models\PesertaDidikAktif;
use App\Models\PesertaDidikBerhenti;
use App\Models\PesertaDidikMengulang;
use App\Models\PesertaDidikPkl;
use App\Support\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $npsn = auth()->user()->npsn;

        // Filter panel kanan: tahun ajaran (data sekolah) + tahun lulus (alumni/tracer).
        $daftarTA = TahunAjaran::daftar(6);
        foreach (['peserta_didik_aktif', 'peserta_didik_pkl', 'dapodik_ptk', 'data_industri'] as $t) {
            if (Schema::hasColumn($t, 'tahun_ajaran')) {
                foreach (DB::table($t)->where('npsn', $npsn)->whereNotNull('tahun_ajaran')
                    ->distinct()->pluck('tahun_ajaran') as $ta) {
                    if (!in_array($ta, $daftarTA, true)) {
                        $daftarTA[] = $ta;
                    }
                }
            }
        }
        $daftarTA = array_values(array_unique($daftarTA));
        sort($daftarTA);
        $taAktif = TahunAjaran::normal((string) $request->query('tahun_ajaran', '')) ?? '';
        if ($taAktif !== '' && !in_array($taAktif, $daftarTA, true)) {
            $daftarTA[] = $taAktif;
            sort($daftarTA);
        }

        $tahunLulusList = DB::table('alumni_bekerja')->where('npsn', $npsn)
            ->whereNotNull('tahun_lulus')->distinct()->orderBy('tahun_lulus')
            ->pluck('tahun_lulus')->map(fn ($v) => (string) $v)->values()->all();
        $tahunLulusAktif = preg_match('/^\d{4}$/', (string) $request->query('tahun_lulus', '')) ? (string) $request->query('tahun_lulus') : '';

        // Helper scoping tahun ajaran (hanya jika kolom ada & filter dipilih).
        $scopeTA = function ($q, string $table) use ($taAktif) {
            if ($taAktif !== '' && Schema::hasColumn($table, 'tahun_ajaran')) {
                $q->where('tahun_ajaran', $taAktif);
            }
            return $q;
        };

        $countAktif = \App\Support\Visibilitas::filter($scopeTA(PesertaDidikAktif::where('npsn', $npsn), 'peserta_didik_aktif'), 'peserta_didik_aktif', $npsn)->count();
        $countPkl = \App\Support\Visibilitas::filter($scopeTA(PesertaDidikPkl::where('npsn', $npsn), 'peserta_didik_pkl'), 'peserta_didik_pkl', $npsn)->count();
        $countMengulang = \App\Support\Visibilitas::filter($scopeTA(PesertaDidikMengulang::where('npsn', $npsn), 'peserta_didik_mengulang'), 'peserta_didik_mengulang', $npsn)->count();
        $countBerhenti = \App\Support\Visibilitas::filter($scopeTA(PesertaDidikBerhenti::where('npsn', $npsn), 'peserta_didik_berhenti'), 'peserta_didik_berhenti', $npsn)->count();
        $countIndustri = \App\Support\Visibilitas::filter($scopeTA(DataIndustri::where('npsn', $npsn), 'data_industri'), 'data_industri', $npsn)->count();
        $countGuruMagang = \App\Support\Visibilitas::filter(GuruMagangIndustri::where('npsn', $npsn), 'guru_magang_industri', $npsn)->count();
        $countGuruTamu = \App\Support\Visibilitas::filter(DB::table('guru_tamu')->where('npsn', $npsn)
            ->when($taAktif !== '', fn ($q) => $q->where('tahun', (int) substr($taAktif, 0, 4))), 'guru_tamu', $npsn)->count();

        // Data dapodik (impor per tahun ajaran)
        $tahun = $taAktif !== '' ? $taAktif : TahunAjaran::berjalan();
        $dapodik = [
            'guru' => \App\Support\Visibilitas::filter($scopeTA(DB::table('dapodik_ptk')->where('npsn', $npsn), 'dapodik_ptk'), 'dapodik_ptk', $npsn)->count(),
            'mou' => \App\Support\Visibilitas::filter($scopeTA(DB::table('mou_kerjasama')->where('npsn', $npsn), 'mou_kerjasama'), 'mou_kerjasama', $npsn)->count(),
            'rombel' => \App\Support\Visibilitas::filter($scopeTA(DB::table('dapodik_rombel')->where('npsn', $npsn), 'dapodik_rombel'), 'dapodik_rombel', $npsn)->count(),
            'jurusan' => \App\Support\Visibilitas::filter($scopeTA(DB::table('kompetensi_keahlian')->where('npsn', $npsn), 'kompetensi_keahlian'), 'kompetensi_keahlian', $npsn)->count(),
        ];

        $statistik = \App\Support\Visibilitas::filter(DB::table('dapodik_statistik')
            ->where('npsn', $npsn), 'dapodik_statistik', $npsn)
            ->when(Schema::hasColumn('dapodik_statistik', 'tahun_ajaran'), fn ($q) => $q->where('tahun_ajaran', $tahun))
            ->orderBy('urutan')
            ->get()
            ->groupBy('kelompok');

        // Sebaran peserta didik: SATU SUMBER dengan kartu atas (peserta_didik_aktif), ikut filter TA & visibilitas.
        $siswa = \App\Support\Visibilitas::filter($scopeTA(DB::table('peserta_didik_aktif')->where('npsn', $npsn), 'peserta_didik_aktif'), 'peserta_didik_aktif', $npsn)
            ->select('jk', 'kelas', 'agama', 'tanggal_lahir')->get();
        $sebaran = $this->hitungSebaranSiswa($siswa);
        if ($siswa->isEmpty()) {
            $sebaran = [];
        }

        $alumniStats = $this->hitungStatistikAlumni($npsn, $tahunLulusAktif);

        // Persentase pengisian tracer: responden alumni / total lulusan (tabel penelusuran_lulusan).
        $qLulusan = DB::table('penelusuran_lulusan')->where('npsn', $npsn);
        if ($tahunLulusAktif !== '') {
            $qLulusan->where('tahun_lulus', $tahunLulusAktif);
        }
        $lulusan = (int) \App\Support\Visibilitas::filter($qLulusan, 'penelusuran_lulusan', $npsn)->sum('jumlah_lulusan');
        $tracerPersen = $lulusan > 0
            ? number_format(min(100, ($alumniStats['total'] ?? 0) / $lulusan * 100), 1, ',', '.')
            : '0';

        $pklStats = [
            'belum_mulai' => \App\Support\Visibilitas::filter($scopeTA(PesertaDidikPkl::where('npsn', $npsn), 'peserta_didik_pkl'), 'peserta_didik_pkl', $npsn)->where('status', 'Belum Mulai')->count(),
            'sedang_berjalan' => \App\Support\Visibilitas::filter($scopeTA(PesertaDidikPkl::where('npsn', $npsn), 'peserta_didik_pkl'), 'peserta_didik_pkl', $npsn)->where('status', 'Sedang Berjalan')->count(),
            'selesai' => \App\Support\Visibilitas::filter($scopeTA(PesertaDidikPkl::where('npsn', $npsn), 'peserta_didik_pkl'), 'peserta_didik_pkl', $npsn)->where('status', 'Selesai')->count(),
        ];

        // Mitra industri yang tampil di dashboard: hanya yang punya nomor MoU terisi.
        $nomorMou = \App\Support\Visibilitas::filter($scopeTA(DB::table('mou_kerjasama')
            ->where('npsn', $npsn), 'mou_kerjasama'), 'mou_kerjasama', $npsn)
            ->whereNotNull('nomor_mou')
            ->whereRaw("TRIM(nomor_mou) NOT IN ('', '-')")
            ->pluck('nomor_mou', 'nama_dudi');

        $recentIndustri = $nomorMou->isEmpty()
            ? collect()
            : \App\Support\Visibilitas::filter($scopeTA(DataIndustri::where('npsn', $npsn), 'data_industri'), 'data_industri', $npsn)
                ->whereIn('nama_industri', $nomorMou->keys()->all())
                ->latest()
                ->take(5)
                ->get()
                ->each(fn ($i) => $i->nomor_mou = $nomorMou[$i->nama_industri] ?? '');

        // Prestasi siswa terbaru
        $recentPrestasi = Schema::hasTable('prestasi_siswa')
            ? \App\Support\Visibilitas::filter(DB::table('prestasi_siswa')->where('npsn', $npsn)
                ->when($taAktif !== '', fn ($q) => $q->whereIn('tahun', [(int) substr($taAktif, 0, 4), (int) substr($taAktif, 0, 4) + 1])),
                'prestasi_siswa', $npsn)
                ->orderByDesc('tahun')->orderByDesc('id')->take(5)->get()
            : collect();

        if ($request->query('format') === 'json') {
            return response()->json([
                'tahun_ajaran' => $taAktif,
                'tahun_lulus' => $tahunLulusAktif,
                'cards' => [
                    'aktif' => $countAktif, 'pkl' => $countPkl, 'industri' => $countIndustri,
                    'alumni' => $alumniStats['total'] ?? 0, 'tracer_persen' => (float) str_replace(',', '.', (string) $tracerPersen),
                    'lulusan' => $lulusan,
                ],
                'dapodik' => $dapodik,
                'sebaran' => $sebaran,
                'pklStats' => $pklStats,
                'alumniStats' => $alumniStats,
            ]);
        }

        return view('dashboard', compact(
            'countAktif', 'countPkl', 'countMengulang', 'countBerhenti',
            'countIndustri', 'countGuruMagang', 'countGuruTamu',
            'alumniStats', 'pklStats', 'sebaran',
            'dapodik', 'statistik', 'tahun',
            'recentIndustri', 'recentPrestasi',
            'tracerPersen', 'lulusan',
            'daftarTA', 'taAktif', 'tahunLulusList', 'tahunLulusAktif',
        ));
    }

    private function hitungStatistikAlumni(string $npsn, string $tahunLulus = ''): array
    {
        $query = \App\Support\Visibilitas::filter(AlumniBekerja::where('npsn', $npsn)->when($tahunLulus !== '', fn ($q) => $q->where('tahun_lulus', $tahunLulus)), 'alumni_bekerja', $npsn);
        $total = (clone $query)->count();

        if ($total === 0) {
            return [
                'total' => 0,
                'bekerja' => 0, 'kuliah' => 0, 'wirausaha' => 0, 'pengangguran' => 0,
                'persen_bekerja' => 0, 'persen_kuliah' => 0, 'persen_wirausaha' => 0, 'persen_pengangguran' => 0,
            ];
        }

        $bekerja = (clone $query)->whereIn('status', ['Bekerja', 'Melanjutkan Studi sambil Bekerja'])->count();
        $kuliah = (clone $query)->whereIn('status', ['Melanjutkan Studi', 'Melanjutkan Studi sambil Bekerja', 'Melanjutkan Studi sambil Wirausaha'])->count();
        $wirausaha = (clone $query)->whereIn('status', ['Wirausaha', 'Melanjutkan Studi sambil Wirausaha'])->count();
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

    /** Sebaran peserta didik dari tabel peserta_didik_aktif (sumber sama dengan KPI atas). */
    private function hitungSebaranSiswa($siswa): array
    {
        $total = $siswa->count();
        if ($total === 0) {
            return [];
        }

        $jk = ['Laki-laki' => 0, 'Perempuan' => 0];
        $kelas = [];
        $agama = [];
        $usia = ['< 6 tahun' => 0, '6 - 12 tahun' => 0, '13 - 15 tahun' => 0, '16 - 20 tahun' => 0, '> 20 tahun' => 0, 'Tidak diketahui' => 0];

        foreach ($siswa as $r) {
            $j = strtoupper(trim((string) $r->jk));
            if ($j === 'L') {
                $jk['Laki-laki']++;
            } elseif ($j === 'P') {
                $jk['Perempuan']++;
            }

            $k = trim((string) $r->kelas);
            $k = $k !== '' ? $k : 'Tidak diketahui';
            $kelas[$k] = ($kelas[$k] ?? 0) + 1;

            $a = trim((string) $r->agama);
            $a = $a !== '' ? $a : 'Tidak diisi';
            $agama[$a] = ($agama[$a] ?? 0) + 1;

            $umur = null;
            if (!empty($r->tanggal_lahir)) {
                try {
                    $umur = \Carbon\Carbon::parse($r->tanggal_lahir)->age;
                } catch (\Throwable) {
                    $umur = null;
                }
            }
            if ($umur === null) {
                $usia['Tidak diketahui']++;
            } elseif ($umur < 6) {
                $usia['< 6 tahun']++;
            } elseif ($umur <= 12) {
                $usia['6 - 12 tahun']++;
            } elseif ($umur <= 15) {
                $usia['13 - 15 tahun']++;
            } elseif ($umur <= 20) {
                $usia['16 - 20 tahun']++;
            } else {
                $usia['> 20 tahun']++;
            }
        }

        // Kelas urut X, XI, XII lalu lainnya
        $urutanKelas = ['X' => 1, 'XI' => 2, 'XII' => 3];
        uksort($kelas, fn ($a, $b) => ($urutanKelas[$a] ?? 99) <=> ($urutanKelas[$b] ?? 99));

        $toRows = fn (array $map): array => array_map(
            fn ($label, $n) => ['label' => (string) $label, 'n' => (int) $n],
            array_keys($map),
            array_values($map)
        );

        $usiaRows = $toRows($usia);
        $usiaRows = array_values(array_filter($usiaRows, fn ($r) => $r['n'] > 0)); // sembunyikan bucket 0

        $kelasRows = [];
        foreach ($kelas as $k => $n) {
            $kelasRows[] = ['label' => $k === 'Tidak diketahui' ? $k : 'Tingkat ' . $k, 'n' => (int) $n];
        }

        return [
            ['kelompok' => 'Jenis kelamin', 'total' => $total, 'rows' => $toRows($jk)],
            ['kelompok' => 'Tingkat pendidikan', 'total' => $total, 'rows' => $kelasRows],
            ['kelompok' => 'Usia', 'total' => $total, 'rows' => $usiaRows],
            ['kelompok' => 'Agama', 'total' => $total, 'rows' => $toRows(collect($agama)->sortDesc()->all())],
        ];
    }
}
